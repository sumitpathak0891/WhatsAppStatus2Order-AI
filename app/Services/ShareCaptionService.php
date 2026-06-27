<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class ShareCaptionService
{
    // WhatsApp Status hard limits
    const SHORT_MAX_CHARS  = 350;
    const SHORT_MAX_LINES  = 8;
    const MEDIUM_MAX_CHARS = 650;
    const MEDIUM_MAX_LINES = 10;

    public function __construct(private readonly SettingService $settings) {}

    // ── Three caption modes ───────────────────────────────────────────────────

    /**
     * Short caption: ≤350 chars, ≤8 lines. Safe default for WhatsApp Status.
     */
    public function shortCaption(Product $product): string
    {
        $url   = $this->shortUrl($product);
        $name  = $this->clampName($product->name, 40);
        $price = '₹' . number_format($product->price, 0);

        $lines = [
            '🔥 NEW ARRIVAL',
            '✨ ' . $name,
            '💰 ' . $price,
        ];

        // One attribute only if it won't push us over
        foreach (['color', 'size', 'material'] as $field) {
            if ($product->$field) {
                $lines[] = '✅ ' . $product->$field;
                break;
            }
        }

        $lines[] = '🚚 Fast Delivery';
        $lines[] = '👇 Order Now';
        $lines[] = $url;

        return $this->enforceLimit(implode("\n", $lines), $url, self::SHORT_MAX_CHARS, self::SHORT_MAX_LINES);
    }

    /**
     * Medium caption: ≤650 chars, ≤10 lines. Suitable for WhatsApp Status.
     */
    public function mediumCaption(Product $product): string
    {
        $url   = $this->shortUrl($product);
        $name  = $this->clampName($product->name, 55);
        $price = '₹' . number_format($product->price, 0);

        $lines = [
            '🔥 NEW ARRIVAL 🔥',
            '✨ ' . $name,
            '💰 Price: ' . $price,
        ];

        if ($product->compare_price && $product->compare_price > $product->price) {
            $lines[] = '🏷️ Was ₹' . number_format($product->compare_price, 0) . ' — Save ' . $product->discount_percent . '%';
        }

        // Up to 2 attributes
        $count = 0;
        foreach (['color', 'size', 'material'] as $field) {
            if ($product->$field && $count < 2) {
                $emoji  = match ($field) { 'color' => '🎨', 'size' => '📏', default => '✅' };
                $lines[] = $emoji . ' ' . ucfirst($field) . ': ' . $product->$field;
                $count++;
            }
        }

        $lines[] = '✅ Premium Quality • 🚚 Fast Delivery';
        $lines[] = '📲 Order Now 👇';
        $lines[] = $url;

        return $this->enforceLimit(implode("\n", $lines), $url, self::MEDIUM_MAX_CHARS, self::MEDIUM_MAX_LINES);
    }

    /**
     * Marketing caption: no length limit. Best for WhatsApp Chat or Broadcast.
     */
    public function marketingCaption(Product $product): string
    {
        $url   = $this->shortUrl($product);
        $name  = $product->name;
        $price = '₹' . number_format($product->price, 0);

        $lines = ['🔥 NEW ARRIVAL 🔥', '', $name, ''];
        $lines[] = '💰 Price: ' . $price;

        if ($product->compare_price && $product->compare_price > $product->price) {
            $lines[] = '🏷️ Was ₹' . number_format($product->compare_price, 0) . ' — Save ' . $product->discount_percent . '%!';
        }

        foreach (['color' => '🎨', 'size' => '📏', 'material' => '✅'] as $field => $emoji) {
            if ($product->$field) $lines[] = $emoji . ' ' . ucfirst($field) . ': ' . $product->$field;
        }

        $lines[] = '';
        $lines[] = '✅ Premium Quality';
        $lines[] = '🚚 Fast Delivery Available';
        $lines[] = '💯 Best Price Guaranteed';
        $lines[] = '📦 Easy Returns';

        if ($desc = $product->ai_description ?: $product->description) {
            $lines[] = '';
            $lines[] = mb_substr(strip_tags($desc), 0, 200);
        }

        $lines[] = '';
        $lines[] = '🛒 Order Now 👇';
        $lines[] = $url;

        if ($product->ai_tags && is_array($product->ai_tags)) {
            $tags = array_map(fn ($t) => '#' . str_replace(' ', '', $t), array_slice($product->ai_tags, 0, 6));
            $lines[] = '';
            $lines[] = implode(' ', $tags);
        }

        return trim(implode("\n", $lines));
    }

    // ── Validation ────────────────────────────────────────────────────────────

    public function validate(string $caption, string $mode): array
    {
        $chars = mb_strlen($caption);
        $lines = substr_count($caption, "\n") + 1;

        [$maxC, $maxL] = match ($mode) {
            'short'  => [self::SHORT_MAX_CHARS,  self::SHORT_MAX_LINES],
            'medium' => [self::MEDIUM_MAX_CHARS, self::MEDIUM_MAX_LINES],
            default  => [PHP_INT_MAX,             PHP_INT_MAX],
        };

        return [
            'chars'      => $chars,
            'lines'      => $lines,
            'max_chars'  => $maxC === PHP_INT_MAX ? null : $maxC,
            'max_lines'  => $maxL === PHP_INT_MAX ? null : $maxL,
            'chars_ok'   => $chars <= $maxC,
            'lines_ok'   => $lines <= $maxL,
            'valid'      => $chars <= $maxC && $lines <= $maxL,
        ];
    }

    // ── AI caption generation ─────────────────────────────────────────────────

    public function aiCaptions(Product $product): array
    {
        $userId = $product->user_id;

        if (! $this->settings->getBool('ai', 'enabled', false, $userId)) {
            return $this->fallbackCaptions($product);
        }

        $apiKey = $this->settings->getString('ai', 'claude_api_key', '', $userId);
        if (! $apiKey) {
            return $this->fallbackCaptions($product);
        }

        $model     = $this->settings->getString('ai', 'model', 'claude-haiku-4-5', $userId);
        $maxTokens = max(1500, (int) $this->settings->get('ai', 'max_tokens', 2048, $userId));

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
        } catch (ConnectionException) {
            return $this->fallbackCaptions($product);
        }

        if (! $response->successful()) {
            return $this->fallbackCaptions($product);
        }

        $raw  = $response->json('content.0.text') ?? '';
        $data = $this->parseJson($raw);

        if (! $data) {
            return $this->fallbackCaptions($product);
        }

        $url  = $this->shortUrl($product);

        // Ensure URL in each caption and enforce length limits
        foreach (['short', 'medium', 'marketing', 'hindi', 'hinglish'] as $key) {
            if (empty($data[$key])) continue;
            if (! str_contains($data[$key], '/p/') && ! str_contains($data[$key], 'http')) {
                $data[$key] .= "\n" . $url;
            }
            // Enforce length on status captions
            if ($key === 'short') {
                $data[$key] = $this->enforceLimit($data[$key], $url, self::SHORT_MAX_CHARS, self::SHORT_MAX_LINES);
            } elseif ($key === 'medium') {
                $data[$key] = $this->enforceLimit($data[$key], $url, self::MEDIUM_MAX_CHARS, self::MEDIUM_MAX_LINES);
            }
        }

        $data['hashtags'] = array_slice(
            array_filter(array_map(
                fn ($h) => ltrim(preg_replace('/[^a-zA-Z0-9\x{0900}-\x{097F}]/u', '', $h), '#'),
                (array) ($data['hashtags'] ?? [])
            )),
            0, 10
        );

        return $data;
    }

    // ── Smart shortening ──────────────────────────────────────────────────────

    /**
     * Shorten a caption to fit within char/line limits while preserving key content.
     * Priority: URL > Price > Name > everything else.
     */
    public function enforceLimit(string $caption, string $url, int $maxChars, int $maxLines): string
    {
        $caption = trim($caption);

        if ($this->fits($caption, $maxChars, $maxLines)) {
            return $caption;
        }

        $lines = explode("\n", $caption);

        // Pass 1 — remove trailing blanks
        while (count($lines) > 1 && trim(end($lines)) === '') {
            array_pop($lines);
        }

        // Pass 2 — collapse multiple consecutive blank lines
        $lines = $this->collapseBlankLines($lines);
        $caption = implode("\n", $lines);
        if ($this->fits($caption, $maxChars, $maxLines)) return $caption;

        // Pass 3 — remove hashtag lines
        $lines = array_values(array_filter($lines, fn ($l) => ! preg_match('/^#[\w]+/', trim($l))));
        $caption = implode("\n", $lines);
        if ($this->fits($caption, $maxChars, $maxLines)) return $caption;

        // Pass 4 — remove lower-priority marketing lines
        $skipKeywords = ['guaranteed', 'easy return', 'secure', 'trusted', 'original price', 'save '];
        $lines = array_values(array_filter($lines, function ($l) use ($skipKeywords) {
            $lower = strtolower($l);
            foreach ($skipKeywords as $kw) {
                if (str_contains($lower, $kw)) return false;
            }
            return true;
        }));
        $caption = implode("\n", $this->collapseBlankLines($lines));
        if ($this->fits($caption, $maxChars, $maxLines)) return $caption;

        // Pass 5 — remove all blank lines
        $lines = array_values(array_filter($lines, fn ($l) => trim($l) !== ''));
        $caption = implode("\n", $lines);
        if ($this->fits($caption, $maxChars, $maxLines)) return $caption;

        // Pass 6 — hard rebuild from essential parts only
        // Find price, name, url in existing lines
        $priceLine = '';
        $nameLine  = '';
        foreach ($lines as $l) {
            if (str_contains($l, '₹') && ! $priceLine) $priceLine = $l;
            if (
                ! str_contains($l, '₹') &&
                ! str_contains($l, 'http') &&
                ! preg_match('/^[🔥✨💰🚚👇📲🛒✅]/u', $l) === false &&
                mb_strlen(trim($l)) > 5 &&
                ! $nameLine
            ) {
                $nameLine = trim($l, "✨ \t");
            }
        }

        $minimal = implode("\n", array_filter([
            '🔥 NEW ARRIVAL',
            $nameLine  ? '✨ ' . $this->clampName($nameLine, 40) : '',
            $priceLine ?: '',
            '🚚 Fast Delivery',
            '👇 Order Now',
            $url,
        ]));

        return $this->fits($minimal, $maxChars, $maxLines)
            ? $minimal
            : implode("\n", array_filter(['🔥 ' . $this->clampName($nameLine ?: 'New Product', 30), $priceLine ?: '', $url]));
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function shortUrl(Product $product): string
    {
        // Always prefer the public_token (short 12-char token → /p/xxxxxxxxxxxx)
        return route('product.show', $product->public_token ?? $product->slug);
    }

    private function fits(string $text, int $maxChars, int $maxLines): bool
    {
        return mb_strlen($text) <= $maxChars && substr_count($text, "\n") + 1 <= $maxLines;
    }

    private function collapseBlankLines(array $lines): array
    {
        $out = [];
        $prev = false;
        foreach ($lines as $l) {
            $blank = trim($l) === '';
            if ($blank && $prev) continue;
            $out[] = $l;
            $prev  = $blank;
        }
        return $out;
    }

    private function clampName(string $name, int $max): string
    {
        return mb_strlen($name) <= $max ? $name : mb_substr($name, 0, $max - 1) . '…';
    }

    private function buildPrompt(Product $product): string
    {
        $url   = $this->shortUrl($product);
        $name  = $product->name;
        $price = '₹' . number_format($product->price, 0);
        $attrs = implode(', ', array_filter([
            $product->color    ? "Color: {$product->color}" : null,
            $product->size     ? "Size: {$product->size}" : null,
            $product->material ? "Material: {$product->material}" : null,
        ])) ?: 'N/A';

        return <<<PROMPT
You are a social media expert for an Indian WhatsApp business.

Generate WhatsApp Status captions. Return ONLY valid JSON, no markdown.

Product:
- Name: {$name}
- Category: {$product->category}
- Price: {$price}
- Attributes: {$attrs}
- Product Link: {$url}

STRICT RULES:
- "short": MAXIMUM 6 lines, MAXIMUM 280 characters (HARD LIMIT). Must include price + link.
- "medium": MAXIMUM 9 lines, MAXIMUM 580 characters (HARD LIMIT). Include details + link.
- "marketing": No limit. Full promotional text for WhatsApp Broadcast/Chat.
- "hindi": Short version in Hindi (Devanagari), same limits as "short".
- "hinglish": Short version in Hinglish (Roman script), same limits as "short".
- "hashtags": Array of exactly 10 hashtags WITHOUT # symbol.

All captions must end with the product link on its own line: {$url}

Return JSON:
{
  "short": "...",
  "medium": "...",
  "marketing": "...",
  "hindi": "...",
  "hinglish": "...",
  "hashtags": ["tag1","tag2","tag3","tag4","tag5","tag6","tag7","tag8","tag9","tag10"]
}
PROMPT;
    }

    private function parseJson(string $raw): ?array
    {
        $raw = preg_replace('/```(?:json)?\s*/i', '', $raw);
        $raw = preg_replace('/```/', '', $raw);
        $data = json_decode(trim($raw), true);
        return is_array($data) ? $data : null;
    }

    private function fallbackCaptions(Product $product): array
    {
        $url   = $this->shortUrl($product);
        $name  = $this->clampName($product->name, 40);
        $price = '₹' . number_format($product->price, 0);

        return [
            'short'     => $this->shortCaption($product),
            'medium'    => $this->mediumCaption($product),
            'marketing' => $this->marketingCaption($product),
            'hindi'     => "🔥 नया प्रोडक्ट\n✨ {$name}\n💰 {$price}\n🚚 फास्ट डिलीवरी\n👇 ऑर्डर करें\n{$url}",
            'hinglish'  => "🔥 New Aa Gaya!\n✨ {$name}\n💰 Sirf {$price}\n🚚 Fast Delivery\n👇 Order Karo\n{$url}",
            'hashtags'  => ['fashion', 'newcollection', 'whatsapp', 'shopping', 'india', 'style', 'trending', 'ethnic', 'handmade', 'offers'],
        ];
    }
}
