<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    public function viewAny(User $user): bool { return $user->can('view products'); }
    public function view(User $user, Product $product): bool { return $user->can('view products'); }
    public function create(User $user): bool { return $user->can('create product'); }
    public function update(User $user, Product $product): bool { return $user->can('edit product'); }
    public function delete(User $user, Product $product): bool { return $user->can('delete product'); }
    public function restore(User $user, Product $product): bool { return $user->hasRole('admin'); }
    public function forceDelete(User $user, Product $product): bool { return $user->hasRole('admin'); }
}
