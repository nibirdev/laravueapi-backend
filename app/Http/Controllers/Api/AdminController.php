<?php

use App\Http\Resources\UserResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;

class AdminController extends Controller
{
    use ApiResponseTrait;

    public function users()
    {
        $users = User::withCount('tasks')->with('tasks')->latest()->get();

        return $this->success(
            UserResource::collection($users)
        );
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:user,admin']);

        $user->update(['role' => $request->role]);

        return $this->success(
            new UserResource($user),
            'Role updated successfully'
        );
    }
}
