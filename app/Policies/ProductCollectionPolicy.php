<?php

namespace App\Policies;

use App\Models\ProductCollection;
use App\Models\User;

class ProductCollectionPolicy
{
    public function view(User $user, ProductCollection $collection): bool
    {
        return $user->id === $collection->user_id;
    }

    public function update(User $user, ProductCollection $collection): bool
    {
        return $user->id === $collection->user_id;
    }

    public function delete(User $user, ProductCollection $collection): bool
    {
        return $user->id === $collection->user_id;
    }
}
