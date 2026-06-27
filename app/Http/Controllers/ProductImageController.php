<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function store(Request $request, Product $product): JsonResponse
    {
        $this->gateProduct($product);

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $count = $product->images()->count();
        $image = $this->productService->uploadImage($request->file('image'), $product, $count);

        return response()->json([
            'success' => true,
            'image'   => [
                'id'            => $image->id,
                'url'           => $image->url,
                'thumbnail_url' => $image->thumbnail_url,
                'is_primary'    => $image->is_primary,
                'sort_order'    => $image->sort_order,
            ],
        ]);
    }

    public function destroy(ProductImage $image): JsonResponse
    {
        $this->gateImage($image);
        $this->productService->deleteImage($image);

        return response()->json(['success' => true]);
    }

    public function setPrimary(ProductImage $image): JsonResponse
    {
        $this->gateImage($image);

        ProductImage::where('product_id', $image->product_id)
            ->update(['is_primary' => false]);

        $image->update(['is_primary' => true]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request, Product $product): JsonResponse
    {
        $this->gateProduct($product);

        $request->validate(['order' => ['required', 'array']]);

        foreach ($request->input('order', []) as $i => $imageId) {
            ProductImage::where('id', (int) $imageId)
                ->where('product_id', $product->id)
                ->update(['sort_order' => $i]);
        }

        return response()->json(['success' => true]);
    }

    private function gateProduct(Product $product): void
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
    }

    private function gateImage(ProductImage $image): void
    {
        if ($image->product->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
