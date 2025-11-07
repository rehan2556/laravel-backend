<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendOrderConfirmationEmail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'name'                => 'required|string',
            'email'               => 'required|email',

        ]);

        $loggedUser = auth('sanctum')->user();
        $sessionId  = $request->header('cart-session-id');

        // ✅ Detect user type & load cart items without existing order_id
        if ($loggedUser) {
            $user = $loggedUser;

            $cartItems = OrderItem::where('user_id', $user->id)
                ->whereNull('order_id')
                ->get();
        } else {
            $user = User::firstOrCreate(
                ['email' => $request->email],
                ['name' => $request->name]
            );

            $cartItems = OrderItem::where('session_id', $sessionId)
                ->whereNull('order_id')
                ->get();
        }

        // ✅ No cart items
        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Cart is empty'
            ], 400);
        }

        // ✅ Address logic
        if ($request->address['is_billing']) {
            $address = $user->addresses()->firstOrCreate(
                ['is_billing' => 1],
                [
                    'street'      => $request->address['street'],
                    'city'        => $request->address['city'],
                    'country'     => $request->address['country'],
                    'state'       => $request->address['state'],
                    'postal_code' => $request->address['postal_code'],
                    'is_billing'  => 1,
                    'is_shipping' => 0
                ]
            );
        } else {
               $address = $user->addresses()->create([
                'street'      => $request->address['street'],
                'city'        => $request->address['city'],
                'country'     => $request->address['country'],
                'state'       => $request->address['state'],
                'postal_code' => $request->address['postal_code'],
                'is_billing'  => 0,
                'is_shipping' => 1,
            ]);

            // Store the created shipping address for later
            $shippingAddressData = $address->toArray();


        }

        //  Calculate total
        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        //  Create Order
        $order = Order::create([
            'user_id'       => $user->id,
            'total_orders'  => $total,
            'status'        => 'pending'
        ]);
        if (isset($shippingAddressData)) 
        {
            $address = $order->addresses()->create($shippingAddressData);
        }

        // Attach order_id to all cart items (no delete)
        if ($loggedUser) {
            OrderItem::where('user_id', $user->id)
                ->whereNull('order_id')
                ->update(['order_id' => $order->id]);
        } else {
            OrderItem::where('session_id', $sessionId)
                ->whereNull('order_id')
                ->update(['order_id' => $order->id]);
        }
      // ✅ Dispatch order confirmation email
       SendOrderConfirmationEmail::dispatch($order);
        return response()->json([
            'status'  => true,
            'message' => 'Order placed successfully',
            'order'   => $order,
            'items'   => $cartItems,
            'address' => $address
        ], 200);
    }

    public function orders(Request $request)
    {
        try {

         $orders = Order::latest()->paginate(10);


            return response()->json([
                'status'  => true,
                'message' => 'Orders fetched successfully',
                'data'    => $orders
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
  public function show($id)
  {
    $order = Order::with(['orderItems.product', 'addresses', 'user.addresses'])
        ->findOrFail($id);

    // Total items
    $totalItems = $order->orderItems->sum('quantity');

    // Items details
    $items = $order->orderItems->map(function ($item) {
        return [
            'name'     => $item->product->product_name,
            'image'    => $item->product->image,
            'price'    => $item->price,
            'quantity' => $item->quantity,
        ];
    });

    // Shipping address: order's shipping OR user's default billing
    $shippingAddress = $order->addresses->where('is_shipping', 1)->first();
    if (!$shippingAddress) {
        $shippingAddress = $order->user->addresses->where('is_billing', 1)->first();
    }

    $data = [
        'order_id'        => $order->id,
        'order_date'      => $order->created_at->format('Y-m-d H:i:s'),
        'total_items'     => $totalItems,
        'items'           => $items,
        'order_total'     => $order->total_orders,
        'shipping_address' => $shippingAddress ? [
            'street'      => $shippingAddress->street,
            'city'        => $shippingAddress->city,
            'state'       => $shippingAddress->state,
            'country'     => $shippingAddress->country,
            'postal_code' => $shippingAddress->postal_code,
        ] : null,
    ];

    return response()->json([
        'status' => true,
        'data'   => $data,
    ]);
    }

    public function generateInvoice($id)
  {
    $order = Order::with(['orderItems.product', 'addresses', 'user.addresses'])
        ->findOrFail($id);

    $shippingAddress = $order->addresses->where('is_shipping', 1)->first();
    if (!$shippingAddress) {
        $shippingAddress = $order->user->addresses->where('is_billing', 1)->first();
    }

    $data = [
        'order' => $order,
        'shipping_address' => $shippingAddress,
    ];

    $pdf = Pdf::loadView('invoices.order', $data);

    return $pdf->download("invoice_order_{$order->id}.pdf");
  }
}
