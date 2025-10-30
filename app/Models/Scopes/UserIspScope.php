<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class UserIspScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // If no one is logged in (e.g., CLI command, login process), do not apply any scope.
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();

        // If the logged-in user is a super_admin or admin, let them see everything.
        if ($user->hasRole(['super_admin', 'admin'])) {
            return;
        }

        // If the user is a project_admin...
        if ($user->hasRole('project_admin')) {
            // ...only show other users they have created OR their own user record.
            $builder->where(function ($query) use ($user) {
                $query->where('created_by_user_id', $user->id) // Users they created
                ->orWhere('id', $user->id);            // Themselves
            });
        }
    }
}
