<?php

namespace App\Policies;

use App\Models\FaqCategory;
use App\Models\User;

class FaqCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, FaqCategory $faqCategory): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, FaqCategory $faqCategory): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, FaqCategory $faqCategory): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
