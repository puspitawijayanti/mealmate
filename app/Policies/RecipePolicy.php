<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

class RecipePolicy
{
    public function view(User $user, Recipe $recipe): bool
    {
        return $recipe->is_public || $recipe->user_id === $user->id || $user->isAdmin();
    }

    public function update(User $user, Recipe $recipe): bool
    {
        return $recipe->user_id === $user->id || $user->isAdmin();
    }

    public function delete(User $user, Recipe $recipe): bool
    {
        return $this->update($user, $recipe);
    }
}
