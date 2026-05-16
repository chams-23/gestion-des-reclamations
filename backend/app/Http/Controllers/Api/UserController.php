<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->query('per_page', 20), 1), 100);

        return UserResource::collection(
            User::query()->orderBy('name')->paginate($perPage)->withQueryString()
        );
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): UserResource|JsonResponse
    {
        $actor = $request->user();
        $newRole = $request->validated('role');

        if ($user->role === User::ROLE_ADMIN && $newRole !== User::ROLE_ADMIN) {
            $otherAdmins = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->where('id', '!=', $user->id)
                ->count();
            if ($otherAdmins < 1) {
                return response()->json(['message' => 'Cannot demote the last administrator.'], 422);
            }
        }

        $user->update(['role' => $newRole]);

        return new UserResource($user->fresh());
    }
}
