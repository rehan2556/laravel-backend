<?php

// 

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login user and return token + role info
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => $user ? 'Invalid password' : 'Invalid email',
            ], 401);
        }

        // Revoke old tokens (optional)
        $user->tokens()->delete();

        // Create new token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Determine role message
        $roleMessage = $user->is_admin ? 'You are admin' : 'You are user';

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'role' => $roleMessage,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => (bool) $user->is_admin,
            ],
            'token' => $token,
        ]);
    }

    public function register(Request $request)
    {
        // Validate request
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed', // confirmed = checks password_confirmation
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'User registered successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => false,
            ],
            'token' => $token
        ], 200);
    }


    /**
     * Logout (invalidate tokens)
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'User logged out successfully',
        ]);
    }

    /**
     * Authenticated user profile
     */
    public function profile()
    {
        $user = User::with(['addresses' => function ($query) {
            $query->billing(); // ✅ apply your local scope here
        }])->find(auth()->id());

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'User data retrieved successfully',
            'user' => $user
        ]);
    }

    public function updateProfile(Request $request)
    {

        // Inline validation
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' .auth()->id(),

            'address.street' => 'required|string|max:255',
            'address.city'   => 'required|string|max:255',
            'address.country' => 'required|string|max:255',
            'address.state'   => 'required|string|max:255',
            'address.postal_code'    => 'required|string|max:20',
            'address.is_billing' => 'nullable|boolean',
        ]);

        // Find logged-in user
        $user = User::find(auth()->id());
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        // ✅ Update user details
        $user->update([
            'name'  => $request->name,
            'email' => $request->email
        ]);

        $billing = $user->addresses()->first(); // Get user's existing address row
        if ($billing) {
            $billing->update([
                'street'      => $request->address['street']      ?? $billing->street,
                'city'        => $request->address['city']        ?? $billing->city,
                'country'     => $request->address['country']     ?? $billing->country,
                'state'       => $request->address['state']       ?? $billing->state,
                'postal_code' => $request->address['postal_code'] ?? $billing->postal_code,
                'is_billing' => 1,
            ]);
        } else {
            $user->addresses()->create([
                'street'      => $request->address['street'],
                'city'        => $request->address['city'],
                'country'     => $request->address['country'],
                'state'       => $request->address['state'],
                'postal_code' => $request->address['postal_code'],
                'is_shipping'  => $request->address['is_shipping'] ?? 0,
                'is_billing'  => 1,
            ]);
        }




        return response()->json([
            'status'  => true,
            'message' => 'Profile updated successfully'
        ]);
    }
    public function getUsers()
    {
        try {

         $users = User::latest()->paginate(10);


            return response()->json([
                'status'  => true,
                'message' => 'users fetched successfully',
                'data'    => $users
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function stats()
    {
        $data = [
            // Total sales: sum of total_orders in orders table
            'total_sales'    => Order::sum('total_orders'),

            // Total orders: count of all rows in orders table
            'total_orders'   => Order::count(),

            // Total users: count of all rows in users table
            'total_users'    => User::count(),

            // Total products: count of all rows in products table
            'total_products' => Product::count(),
        ];

        return response()->json([
            'status'  => true,
            'message' => 'Dashboard statistics fetched successfully',
            'data'    => $data
        ]);
    }

}
