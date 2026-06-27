<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\AiProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiProductController extends Controller
{
    public function __construct(private readonly AiProductService $ai) {}

    public function enrich(Product $product): JsonResponse
    {
        if ($product->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized.'], 403);
        }

        try {
            $result = $this->ai->enrich($product);
            return response()->json(['success' => true, 'data' => $result]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function apply(Request $request, Product $product): JsonResponse
    {
        if ($product->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized.'], 403);
        }

        $data = $request->only(['ai_description', 'seo_description', 'ai_tags', 'ai_faqs', 'ai_suggested_price']);

        // Decode JSON-stringified arrays sent from the frontend
        foreach (['ai_tags', 'ai_faqs'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $decoded = json_decode($data[$field], true);
                if (is_array($decoded)) {
                    $data[$field] = $decoded;
                }
            }
        }

        $this->ai->applyToProduct($product, $data);

        return response()->json(['success' => true, 'message' => 'AI enhancements saved to product.']);
    }
}
