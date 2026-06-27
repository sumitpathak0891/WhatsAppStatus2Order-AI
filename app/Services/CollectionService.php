<?php

namespace App\Services;

use App\Models\ProductCollection;
use Illuminate\Support\Str;

class CollectionService
{
    public function create(int $userId, array $data): ProductCollection
    {
        return ProductCollection::create([
            'user_id'      => $userId,
            'name'         => $data['name'],
            'slug'         => ProductCollection::generateSlug($data['name']),
            'public_token' => ProductCollection::generateToken(),
            'description'  => $data['description'] ?? null,
            'status'       => $data['status'] ?? 'active',
        ]);
    }

    public function syncProducts(ProductCollection $collection, array $productIds): void
    {
        $syncData = [];
        foreach ($productIds as $i => $id) {
            $syncData[$id] = ['sort_order' => $i + 1];
        }
        $collection->products()->sync($syncData);
    }

    public function incrementViews(ProductCollection $collection): void
    {
        $collection->increment('views');
    }

    public function incrementShares(ProductCollection $collection): void
    {
        $collection->increment('shares');
    }
}
