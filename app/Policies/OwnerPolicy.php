<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Data pribadi (meal plan, daftar belanja, pengeluaran) hanya boleh diubah pemiliknya.
 */
class OwnerPolicy
{
    public function update(User $user, Model $model): bool
    {
        return $model->user_id === $user->id;
    }

    public function delete(User $user, Model $model): bool
    {
        return $model->user_id === $user->id;
    }
}
