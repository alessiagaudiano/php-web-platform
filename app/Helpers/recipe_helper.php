<?php

use App\Models\UserModel;

function currentUserRole(): ?string
{
    if (!logged_in()) {
        return null;
    }

    $userModel = new UserModel();
    $user = $userModel->find(auth()->id());

    return $user['role'] ?? null;
}

function canEditRecipe(array $recipe): bool
{
    if (!logged_in()) {
        return false;
    }
    log_message('debug', "User ID: $userId, Recipe User ID: {$recipe['user_id']}, Role: $userRole");
    return auth()->id() == $recipe['user_id'] || currentUserRole() === 'admin';

}
