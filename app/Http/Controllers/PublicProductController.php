<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProductController extends Controller
{
    public function __construct(private readonly SettingService $settings) {}

    public function show(string $slug): View
    {
        $product = Product::with(['images', 'user'])
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('public_token', $slug);
            })
            ->where('status', 'active')
            ->firstOrFail();

        $product->increment('views');

        $userId    = $product->user_id;
        $shopName  = $this->settings->getString('general', 'shop_name', $product->user->name, $userId);
        $shopPhone = preg_replace('/[^0-9]/', '', $this->settings->getString('whatsapp', 'business_number', '', $userId));

        // Ensure Indian prefix
        if ($shopPhone && (! str_starts_with($shopPhone, '91') || strlen($shopPhone) < 12)) {
            $shopPhone = '91' . ltrim($shopPhone, '0');
        }

        $productUrl = $product->public_url;

        // Build the "Buy on WhatsApp" pre-filled message
        $buyMessage  = "Hello 👋\n\n";
        $buyMessage .= "I want to order:\n\n";
        $buyMessage .= "*{$product->name}*\n";
        $buyMessage .= "Price: ₹" . number_format($product->price, 0) . "\n";
        if ($product->color)    $buyMessage .= "Color: {$product->color}\n";
        if ($product->size)     $buyMessage .= "Size: {$product->size}\n";
        $buyMessage .= "\nProduct Link: {$productUrl}\n\n";
        $buyMessage .= "Please guide me further.";

        $whatsappLink = $shopPhone
            ? 'https://wa.me/' . $shopPhone . '?text=' . rawurlencode($buyMessage)
            : ($product->whatsapp_link ?: '');

        // Related products (same category, active, not this product, max 4)
        $related = Product::where('user_id', $product->user_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->when($product->category, fn ($q) => $q->where('category', $product->category))
            ->with('primaryImage')
            ->limit(4)
            ->get();

        return view('public.product', compact('product', 'shopName', 'shopPhone', 'whatsappLink', 'related', 'productUrl'));
    }

    public function trackInteraction(Request $request, string $slug): JsonResponse
    {
        $product = Product::where(function ($q) use ($slug) {
            $q->where('slug', $slug)->orWhere('public_token', $slug);
        })->where('status', 'active')->first();

        if (! $product) {
            return response()->json(['ok' => false]);
        }

        $type = $request->input('type');

        if ($type === 'whatsapp_click') {
            $product->increment('whatsapp_click_count');
        }

        return response()->json(['ok' => true]);
    }
}
