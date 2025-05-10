<?php
use App\Models\UserModel;

function logged_in(): bool {
    return session()->has('logged_in');
}

function user() {
    return (new UserModel())->find(session()->get('user_id'));
}

function in_groups(string $group): bool {
    $user = user();
    return $user && $user->role === $group;
}
