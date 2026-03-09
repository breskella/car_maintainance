<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeleteRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Traits\ApiResponse;

class AdminController extends Controller
{
    use ApiResponse;
    /**
     * List pending delete requests.
     */
    public function listDeleteRequests(): JsonResponse
    {
        $requests = DeleteRequest::with('customer')
            ->where('status', 'pending')
            ->get();

        return $this->success($requests, 'Pending delete requests retrieved.');
    }

    /**
     * List all users (admin only).
     */
    public function listUsers(): JsonResponse
    {
        $users = User::all();
        return $this->success($users, 'Users retrieved.');
    }

    /**
     * Create a new user (admin).
     */
    public function createUser(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,employee,customer',
        ]);
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        return $this->success($user, 'User created.', 201);
    }

    /**
     * Show a specific user.
     */
    public function showUser($id): JsonResponse
    {
        $user = User::find($id);
        if (! $user) {
            return $this->error('User not found', null, 404);
        }
        return $this->success($user, 'User retrieved');
    }

    /**
     * Update a user (admin or employee depending on role checking elsewhere).
     */
    public function updateUser(Request $request, $id): JsonResponse
    {
        $user = User::find($id);
        if (! $user) {
            return $this->error('User not found', null, 404);
        }
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$id,
            'password' => 'sometimes|string|min:8',
            'role' => 'sometimes|in:admin,employee,customer',
        ]);
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $user->update($data);
        return $this->success($user, 'User updated');
    }

    /**
     * Delete any user (admin only).
     */
    public function deleteUser($id): JsonResponse
    {
        $user = User::find($id);
        if (! $user) {
            return $this->error('User not found', null, 404);
        }
        $user->delete();
        return $this->success(null, 'User deleted');
    }

    /**
     * Approve a delete request and delete the customer.
     */
    public function approveDelete(Request $request, $id): JsonResponse
    {
        $req = DeleteRequest::find($id);
        if (! $req || $req->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Request not found or not pending.',
                'data' => null,
            ], 404);
        }

        $req->status = 'approved';
        $req->save();

        // delete the customer account
        $user = User::find($req->customer_id);
        if ($user) {
            $user->delete();
        }

        return $this->success(null, 'Customer account deleted.');
    }

    /**
     * Reject a delete request.
     */
    public function rejectDelete(Request $request, $id): JsonResponse
    {
        $req = DeleteRequest::find($id);
        if (! $req || $req->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Request not found or not pending.',
                'data' => null,
            ], 404);
        }

        $req->status = 'rejected';
        $req->save();

        return $this->success(null, 'Delete request rejected.');
    }
}
