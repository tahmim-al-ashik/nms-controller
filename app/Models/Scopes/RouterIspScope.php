<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class RouterIspScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // First, check if there is an authenticated user.
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();

        // If the user is a super_admin or admin, let them see everything.
        if ($user->hasRole(['super_admin', 'admin'])) {
            return;
        }

        // If the user is a project_admin and belongs to an ISP, apply the scope.
        if ($user->hasRole('project_admin') && $user->isp_id) {
            // This finds all routers where the creator of the router belongs to the same ISP as the logged-in user.
            $builder->whereHas('creator', function ($query) use ($user) {
                $query->where('isp_id', $user->isp_id);
            });
        }
    }
}
