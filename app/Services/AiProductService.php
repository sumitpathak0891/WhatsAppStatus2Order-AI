<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AiProductService
{
    public function __construct(private readonly SettingService $settings) {}

    public function enrich(Product $product): array
    {
        $userId = $product->user_id;

        if (! $this->settings->getBool('ai', 'enabled', false, $userId)) {
            throw new \RuntimeException('AI integration is not enabled. Go to Settings → AI to enable it.');
        }

        $apiKey = $this->settings->getString('ai', 'claude_api_key', '', $userId);
        if (! $apiKey) {
            throw new \RuntimeException('Claude API key is not configured. Add it in Settings → AI.');
        }

        $model     = $this->settings->getString('ai', 'model', 'claude-haiku-4-5', $userId);
        $maxTokens = max(1024, (int) $this->settings->get('ai', 'max_tokens', 2048, $userId));

        try {
            $response = Http::withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type'      => 'application/json',
            ])->timeout(45)->post('https://api.anthropic.com/v1/messages', [
                'model'      => $model,
                'max_tokens' => $maxTokens,
                'messages'   => [['role' => 'user', 'content' => $this->buildPrompt($product)]],
            ]);
        } catch (ConnectionException $e) {
            throw new \RuntimeException('Could not reach Claude API: ' . $e->getMessage());
        }

        if (! $response->successful()) {
            $msg = $response->json('error.message') ?? ('HTTP ' . $response->status());
            throw new \RuntimeException('Claude API error: ' . $msg);
        }

        $rawText = $response->json('content.0.text') ?? '';

        return $this->parseResponse($rawText);
    }

    public function applyToProduct(Product $product, array $data): void
    {
        $allowed = ['ai_description', 'seo_description', 'ai_tags', 'ai_faqs', 'ai_suggested_price'];
        $update  = array_intersect_key($data, array_flip($allowed));

        if (! empty($update)) {
            $product->update($update);
        }
    }

    private function buildPrompt(Product $product): string
    {
        $lines = [
            'You are a product copywriter for an Indian e-commerce WhatsApp selling platform.',
            'Generate engaging marketing content for the product below.',
            '',
            'PRODUCT DETAILS:',
            "Name: {$product->name}",
        ];

        if ($product->category)    $lines[] = "Category: {$product->category}";
        if ($product->brand)       $lines[] = "Brand: {$product->brand}";
        if ($product->description) $lines[] = "Description: {$product->description}";
        if ($product->price)       $lines[] = "Selling Price: ₹{$product->price}";
        if ($product->color)       $lines[] = "Color: {$product->color}";
        if ($product->size)        $lines[] = "Size: {$product->size}";
        if ($product->material)    $lines[] = "Material: {$product->material}";
        if ($product->weight)      $lines[] = "Weight: {$product->weight}";

        $lines[] = '';
        $lines[] = 'OUTPUT REQUIREMENT:';
        $lines[] = 'Return ONLY a valid JSON object with these exact keys — no markdown fences, no extra text:';
        $lines[] = '';
        $lines[] = '- "ai_description": 3–4 paragraph rich product description in natural English for Indian buyers. Highlight quality, value, and occasions/use cases.';
        $lines[] = '- "seo_description": A single SEO meta-description sentence, strictly under 160 characters.';
        $lines[] = '- "ai_tags": JSON array of 8–10 relevant search keywords/tags as strings.';
        $lines[] = '- "ai_faqs": JSON array of 4–5 objects, each with "question" (string) and "answer" (string) keys — common buyer questions for this product type.';
        $lines[] = '- "ai_suggested_price": Suggested competitive retail price in INR as a plain number (no ₹ symbol, no quotes).';

        return implode("\n", $lines);
    }

    private function parseResponse(string $raw): array
    {
        // Strip markdown code fences if Claude wraps the JSON
        $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
        $clean = preg_replace('/\s*```$/m', '', $clean);

        $data = json_decode(trim($clean), true);

        if (! is_array($data)) {
            throw new \RuntimeException('AI returned an unexpected response format. Please try again.');
        }

        return [
            'ai_description'     => isset($data['ai_description'])     ? (string) $data['ai_description']             : null,
            'seo_description'    => isset($data['seo_description'])     ? substr((string) $data['seo_description'], 0, 160) : null,
            'ai_tags'            => is_array($data['ai_tags'] ?? null)  ? array_values(array_filter($data['ai_tags'], 'is_string')) : [],
            'ai_faqs'            => is_array($data['ai_faqs'] ?? null)  ? $this->sanitizeFaqs($data['ai_faqs'])        : [],
            'ai_suggested_price' => is_numeric($data['ai_suggested_price'] ?? null) ? (float) $data['ai_suggested_price'] : null,
        ];
    }

    private function sanitizeFaqs(array $raw): array
    {
        $out = [];
        foreach ($raw as $item) {
            if (is_array($item) && isset($item['question'], $item['answer'])) {
                $out[] = [
                    'question' => (string) $item['question'],
                    'answer'   => (string) $item['answer'],
                ];
            }
        }
        return $out;
    }
}
