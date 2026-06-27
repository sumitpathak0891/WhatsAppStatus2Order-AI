<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ShareCaptionService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShareStatusController extends Controller
{
    public function __construct(
        private readonly ShareCaptionService $captions,
        private readonly SettingService $settings,
    ) {}

    public function show(Product $product): View
    {
        $this->gate($product);
        $product->load('images');

        $shortCaption     = $this->captions->shortCaption($product);
        $mediumCaption    = $this->captions->mediumCaption($product);
        $marketingCaption = $this->captions->marketingCaption($product);
        $shortUrl         = $this->captions->shortUrl($product);
        $sellerPhone      = $this->settings->getString('whatsapp', 'business_number', '', $product->user_id);

        return view('products.share', compact(
            'product',
            'shortCaption',
            'mediumCaption',
            'marketingCaption',
            'shortUrl',
            'sellerPhone',
        ));
    }

    public function trackShare(Request $request, Product $product): JsonResponse
    {
        $this->gate($product);
        $product->increment('share_count');

        return response()->json(['success' => true, 'share_count' => $product->share_count]);
    }

    public function aiCaption(Request $request, Product $product): JsonResponse
    {
        $this->gate($product);
        $captions = $this->captions->aiCaptions($product);

        return response()->json(['success' => true, 'captions' => $captions]);
    }

    private function gate(Product $product): void
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
