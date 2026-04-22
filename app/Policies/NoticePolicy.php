<?php
namespace App\Policies;

use App\Models\{Notice, User};

class NoticePolicy
{
    public function viewAny(User $user): bool {
        return true; // all authenticated users can list
    }

    public function create(User $user): bool {
        return in_array($user->role, ['admin', 'faculty']);
    }

    public function update(User $user, Notice $notice): bool {
        // Admin can update anything; faculty only their own notices
        if ($user->isAdmin()) return true;
        return $user->id === $notice->user_id;
    }

    public function delete(User $user, Notice $notice): bool {
        return $user->isAdmin() || $user->id === $notice->user_id;
    }

    public function approve(User $user): bool {
        return $user->isAdmin();
    }
}
