<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCollection;
use App\Services\CollectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    public function __construct(private readonly CollectionService $service) {}

    public function index()
    {
        $collections = ProductCollection::where('user_id', Auth::id())
            ->withCount('products')
            ->latest()
            ->paginate(12);

        return view('collections.index', compact('collections'));
    }

    public function create()
    {
        $products = Product::where('user_id', Auth::id())
            ->whereIn('status', ['active', 'draft'])
            ->orderBy('name')
            ->get();

        return view('collections.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string|max:1000',
            'status'        => 'required|in:active,draft',
            'product_ids'   => 'nullable|array',
            'product_ids.*' => 'integer|exists:products,id',
            'banner'        => 'nullable|image|max:4096',
        ]);

        $collection = $this->service->create(Auth::id(), $validated);

        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('collection-banners', 'public');
            $collection->update(['banner' => $path]);
        }

        if (!empty($validated['product_ids'])) {
            $this->service->syncProducts($collection, $validated['product_ids']);
        }

        return redirect()->route('collections.show', $collection)
            ->with('success', "Collection \"{$collection->name}\" created successfully!");
    }

    public function show(ProductCollection $collection)
    {
        $this->ownerCheck($collection);
        $collection->loadCount('products')->load('products');

        return view('collections.show', compact('collection'));
    }

    public function edit(ProductCollection $collection)
    {
        $this->ownerCheck($collection);
        $collection->load('products');

        $products = Product::where('user_id', Auth::id())
            ->whereIn('status', ['active', 'draft'])
            ->orderBy('name')
            ->get();

        $selectedIds = $collection->products->pluck('id')->toArray();

        return view('collections.edit', compact('collection', 'products', 'selectedIds'));
    }

    public function update(Request $request, ProductCollection $collection)
    {
        $this->ownerCheck($collection);

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string|max:1000',
            'status'        => 'required|in:active,draft',
            'product_ids'   => 'nullable|array',
            'product_ids.*' => 'integer|exists:products,id',
            'banner'        => 'nullable|image|max:4096',
        ]);

        $updateData = [
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'],
        ];

        if ($request->hasFile('banner')) {
            // Delete old banner if it exists
            if ($collection->banner) {
                Storage::disk('public')->delete($collection->banner);
            }
            $updateData['banner'] = $request->file('banner')->store('collection-banners', 'public');
        }

        $collection->update($updateData);

        $this->service->syncProducts($collection, $validated['product_ids'] ?? []);

        return redirect()->route('collections.show', $collection)
            ->with('success', 'Collection updated successfully!');
    }

    public function destroy(ProductCollection $collection)
    {
        $this->ownerCheck($collection);
        $collection->delete();

        return redirect()->route('collections.index')
            ->with('success', 'Collection deleted.');
    }

    public function updateProducts(Request $request, ProductCollection $collection)
    {
        $this->ownerCheck($collection);
        $ids = $request->validate(['product_ids' => 'nullable|array'])['product_ids'] ?? [];
        $this->service->syncProducts($collection, $ids);

        return response()->json(['success' => true]);
    }

    public function regenerateToken(ProductCollection $collection)
    {
        $this->ownerCheck($collection);
        $collection->update(['public_token' => ProductCollection::generateToken()]);

        return response()->json(['token' => $collection->public_token, 'url' => $collection->public_url]);
    }

    private function ownerCheck(ProductCollection $collection): void
    {
        if ($collection->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
