<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
 public function addToCart(Request $request)
{
    try {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|not_in:0'
        ]);

        $user = auth('api')->user();


        $userId = $user->id ?? null;
        $sessionId = $request->header('cart-session-id');

        if (!$sessionId && !$userId) {
            $sessionId = Str::uuid()->toString();
        }

        $product = Product::findOrFail($request->product_id);

        // find existing cart item (not checkout items)
        $existingItem = OrderItem::where('product_id', $request->product_id)
            ->whereNull('order_id')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId))
            ->first();


        // ====== CREATE NEW CART ROW ======
        if (!$existingItem) {

            if ($product->quantity < $request->quantity) {
                return response()->json([
                    'status' => false,
                    'message' => 'Not enough stock'
                ], 400);
            }

            $cartItem = OrderItem::create([
                'product_id' => $request->product_id,
                'user_id'    => $userId,
                'session_id' => $userId ? null : $sessionId,
                'quantity'   => $request->quantity,
                'price'      => $product->price,
                'order_id'   => null
            ]);

            $product->quantity -= $request->quantity;
            $product->save();

            $msg = "Item added to cart";
        }


        // ====== UPDATE EXISTING CART ROW ======
        if ($existingItem) {
            $newQty = $existingItem->quantity + $request->quantity;

            if ($newQty < 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Quantity cannot be negative'
                ], 400);
            }

            // decreasing
            if ($request->quantity < 0) {
                $existingItem->quantity = $newQty;
                $existingItem->save();

                $product->quantity += abs($request->quantity);
                $product->save();

                if ($newQty == 0) {
                    $existingItem->delete();
                    return response()->json([
                        'status' => true,
                        'message' => 'Item removed from cart',
                        'cart_session_id' => $sessionId
                    ]);
                }

                $cartItem = $existingItem;
                $msg = "Quantity decreased";
            }

            // increasing
            if ($request->quantity > 0) {

                if ($product->quantity < $request->quantity) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Not enough stock'
                    ], 400);
                }

                $existingItem->quantity = $newQty;
                $existingItem->save();

                $product->quantity -= $request->quantity;
                $product->save();

                $cartItem = $existingItem;
                $msg = "Quantity increased";
            }
        }

        return response()->json([
            'status'  => true,
            'message' => $msg ?? "Cart updated",
            'data'    => $cartItem,
            'cart_session_id' => $sessionId
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}



    public function getCartCounts(Request $request)
    {
        try {
            $user = auth('api')->user();
            $userId = $user->id ?? null;
            $sessionId = $request->header('cart-session-id');

            // ✅ Build query
            $query = OrderItem::query();

            if ($userId) {
                // Logged-in user
                $query->where('user_id', $userId);
            } else {
                // Guest user using session ID
                $query->where('session_id', $sessionId);
            }

            // ✅ Only count items not yet ordered
            $query->whereNull('order_id');

            // ✅ Get total quantity in cart
            $totalQuantity = $query->sum('quantity');

            return response()->json([
                'status'        => true,
                'message'       => 'Cart quantity fetched successfully',
                'cart_quantity' => $totalQuantity,
                'cart_session_id' => $sessionId
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function cartItems(Request $request)
    {
        try {
            $user = auth('api')->user();
            $userId = $user->id ?? null;
            $sessionId = $request->header('cart-session-id');

            // ✅ Build query
            $query = OrderItem::with('product');

            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }

            $query->whereNull('order_id');

            $items = $query->get();

            return response()->json([
                'status' => true,
                'message' => 'Cart items fetched successfully',
                'cart_items' => $items
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteCartItem($id)
    {
        try {
            $user = auth('api')->user();
            $sessionId = request()->header('cart-session-id');

            // Find cart item
            $cartItem = OrderItem::with('product')->find($id);

            if (!$cartItem) {
                return response()->json([
                    'status' => false,
                    'message' => 'Cart item not found'
                ], 404);
            }

            // If item is already ordered, cannot delete
            if ($cartItem->order_id !== null) {
                return response()->json([
                    'status' => false,
                    'message' => 'You cannot remove items from a placed order'
                ], 400);
            }

            // Logged in user check
            if ($user) {
                if ($cartItem->user_id !== $user->id) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Unauthorized action'
                    ], 403);
                }
            } 
            // Guest user check
            else {
                if ($cartItem->session_id !== $sessionId) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Unauthorized action'
                    ], 403);
                }
            }

            // ✅ Restore product quantity
            if ($cartItem->product) {
                $cartItem->product->quantity += $cartItem->quantity;
                $cartItem->product->save();
            }

            // ✅ Delete cart item
            $cartItem->delete();

            return response()->json([
                'status' => true,
                'message' => 'Cart item deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
