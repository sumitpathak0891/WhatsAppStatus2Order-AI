<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(Request $request): View
    {
        $uid   = $request->user()->id;
        $query = Product::where('user_id', $uid)->with('primaryImage');

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Product::CATEGORIES;

        $stats = [
            'total'        => Product::where('user_id', $uid)->count(),
            'active'       => Product::where('user_id', $uid)->where('status', 'active')->count(),
            'draft'        => Product::where('user_id', $uid)->where('status', 'draft')->count(),
            'out_of_stock' => Product::where('user_id', $uid)->where('status', 'out_of_stock')->count(),
            'total_views'  => Product::where('user_id', $uid)->sum('views'),
        ];

        return view('products.index', compact('products', 'stats', 'categories'));
    }

    public function create(): View
    {
        return view('products.create', ['categories' => Product::CATEGORIES]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;
        $v   = $request->validated();

        $product = Product::create([
            'user_id'      => $uid,
            'name'         => $v['name'],
            'slug'         => $this->productService->generateSlug($v['name']),
            'public_token' => $this->productService->generatePublicToken(),
            'category'     => $v['category'] ?? null,
            'description'  => $v['description'] ?? null,
            'price'        => $v['price'],
            'cost_price'   => $v['cost_price'] ?? null,
            'stock'        => $v['stock'] ?? 0,
            'sku'          => $v['sku'] ?? null,
            'brand'        => $v['brand'] ?? null,
            'color'        => $v['color'] ?? null,
            'size'         => $v['size'] ?? null,
            'material'     => $v['material'] ?? null,
            'weight'       => $v['weight'] ?? null,
            'status'       => $v['status'],
        ]);

        // Upload initial images submitted with the form
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $this->productService->uploadImage($file, $product, $i);
            }
        }

        $this->productService->refreshWhatsAppLink($product);

        return redirect()->route('products.edit', $product)
            ->with('success', 'Product created! You can upload more images below.');
    }

    public function show(Product $product): View
    {
        $this->gate($product);
        $product->load(['images', 'orderItems']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $this->gate($product);
        $product->load('images');

        return view('products.edit', [
            'product'    => $product,
            'categories' => Product::CATEGORIES,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->gate($product);
        $v = $request->validated();

        $slug = $product->name !== $v['name']
            ? $this->productService->generateSlug($v['name'], $product->id)
            : $product->slug;

        $product->update([
            'name'        => $v['name'],
            'slug'        => $slug,
            'category'    => $v['category'] ?? null,
            'description' => $v['description'] ?? null,
            'price'       => $v['price'],
            'cost_price'  => $v['cost_price'] ?? null,
            'stock'       => $v['stock'] ?? 0,
            'sku'         => $v['sku'] ?? null,
            'brand'       => $v['brand'] ?? null,
            'color'       => $v['color'] ?? null,
            'size'        => $v['size'] ?? null,
            'material'    => $v['material'] ?? null,
            'weight'      => $v['weight'] ?? null,
            'status'      => $v['status'],
        ]);

        $this->productService->refreshWhatsAppLink($product);

        return back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->gate($product);

        foreach ($product->images as $image) {
            $this->productService->deleteImage($image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function publish(Product $product): JsonResponse
    {
        $this->gate($product);
        $product->update(['status' => 'active']);
        $this->productService->refreshWhatsAppLink($product);

        return response()->json([
            'success'    => true,
            'public_url' => $product->public_url,
            'message'    => 'Product is now live!',
        ]);
    }

    private function gate(Product $product): void
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
