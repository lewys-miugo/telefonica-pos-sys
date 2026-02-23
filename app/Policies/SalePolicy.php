<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SalePolicy
{
    public function viewAny(User $user): bool { return $user->can('view sales'); }
    public function view(User $user, Sale $sale): bool { return $user->can('view sales') || ($user->can('view own sales') && $sale->user_id === $user->id); }
    public function create(User $user): bool { return $user->can('create sale'); }
    public function update(User $user, Sale $sale): bool { return $user->can('edit sale'); }
    public function delete(User $user, Sale $sale): bool { return $user->can('refund sale'); }
    public function restore(User $user, Sale $sale): bool { return $user->hasRole('admin'); }
    public function forceDelete(User $user, Sale $sale): bool { return $user->hasRole('admin'); }
}
