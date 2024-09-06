<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Resources\UserResource;
use App\Http\Requests\User\UpdateUserRequest;


class UserController extends Controller
{
    // List all users
    public function index()
    {
        // $users = User::all();
        $users = User::paginate(10);
        return UserResource::collection($users);
    }

    // Show a single user
    public function show(User $user)
    {
        return UserResource::make($user);
    }


    // Update a user's details
    public function update(UpdateUserRequest $request, User $user)
    {

        // Get validated data
        $data = $request->validated();

        $user->update($data);

        // Return a response
        return response()->json([
            'message' => 'User updated successfully.',
            'data' => UserResource::make($user)
        ]);

    }

    // Delete a user
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
}
