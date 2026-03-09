<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeleteRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use App\Traits\ApiResponse;

class CustomerController extends Controller
{
    use ApiResponse;
    /**
     * List all customers (admin only).
     */
    public function index(Request $request): JsonResponse
    {
        // admin middleware ensures access
        $customers = User::where('role','customer')->get();
        return $this->success($customers, 'Customers retrieved.');
    }

    /**
     * Create a new customer (admin only).
     */
    public function store(Request $request): JsonResponse
    {
        // admin middleware ensures access
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'customer';
        $customer = User::create($data);
        return $this->success($customer, 'Customer created.', 201);
    }

    /**
     * Show a specific customer. Accessible by admin or the customer himself.
     */
    public function show(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $user->id != $id) {
            return response()->json(['status'=>'error','message'=>'Forbidden','data'=>null],403);
        }
        $customer = User::where('id',$id)->where('role','customer')->first();
        if (! $customer) {
            return $this->error('Customer not found', null, 404);
        }
        return $this->success($customer, 'Customer retrieved');
    }

    /**
     * Update customer details. Admin or same customer.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $user->id != $id) {
            return response()->json(['status'=>'error','message'=>'Forbidden','data'=>null],403);
        }
        $customer = User::where('id',$id)->where('role','customer')->first();
        if (! $customer) {
            return $this->error('Customer not found', null, 404);
        }
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$id,
        ]);
        $customer->update($data);
        return $this->success($customer, 'Customer updated');
    }

    /**
     * Delete a customer (admin only).
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        // admin middleware ensures access
        $customer = User::where('id',$id)->where('role','customer')->first();
        if (! $customer) {
            return $this->error('Customer not found', null, 404);
        }
        $customer->delete();
        return $this->success(null, 'Customer deleted');
    }

    /**
     * Customer submits a delete request.
     */
    public function requestDeletion(Request $request): JsonResponse
    {
        $user = $request->user();

        // only customers may hit this route (middleware ensures role)
        $existing = DeleteRequest::where('customer_id', $user->id)
                                  ->where('status', 'pending')
                                  ->first();
        if ($existing) {
            return $this->validationError('You already have a pending delete request.', 'Validation Error', 422);
        }

        $req = DeleteRequest::create([ 'customer_id' => $user->id ]);

        return $this->success($req, 'Delete request submitted.', 1);
    }
}
