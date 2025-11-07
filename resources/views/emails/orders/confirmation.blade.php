<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8f8f8;
            color: #1a1a1a;
            line-height: 1.6;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            background: linear-gradient(135deg, #1a1a1a 0%, #333333 100%);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        
        .header p {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 500;
        }
        
        .content {
            padding: 40px 30px;
        }
        
        .greeting {
            margin-bottom: 30px;
        }
        
        .greeting h2 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a1a1a;
        }
        
        .greeting p {
            font-size: 14px;
            color: #666666;
        }
        
        .order-info {
            background-color: #f9f9f9;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .info-item {
            flex: 1;
            min-width: 150px;
        }
        
        .info-item label {
            font-size: 12px;
            color: #999999;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .info-item value {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
            margin-top: 5px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .product-item {
            display: flex;
            gap: 16px;
            padding: 18px;
            background-color: #f9f9f9;
            border-radius: 8px;
            margin-bottom: 12px;
            border: 1px solid #f0f0f0;
        }
        
        .product-image {
            flex-shrink: 0;
            width: 100px;
            height: 100px;
            background-color: #e8e8e8;
            border-radius: 6px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .product-name {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
        }
        
        .product-meta {
            font-size: 13px;
            color: #999999;
            margin-bottom: 8px;
        }
        
        .product-price {
            font-size: 15px;
            font-weight: 700;
            color: #1a1a1a;
        }
        
        .price-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #f0f0f0;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .price-row label {
            color: #666666;
        }
        
        .price-row.total {
            border-top: 2px solid #e0e0e0;
            padding-top: 12px;
            margin-bottom: 0;
        }
        
        .price-row.total label,
        .price-row.total value {
            font-weight: 700;
            font-size: 16px;
            color: #1a1a1a;
        }
        
        .price-row value {
            font-weight: 600;
            color: #1a1a1a;
        }
        
        .shipping-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #f0f0f0;
            margin-bottom: 30px;
        }
        
        .address-box {
            font-size: 13px;
            line-height: 1.8;
            color: #666666;
        }
        
        .address-box strong {
            color: #1a1a1a;
            font-weight: 600;
        }
        
        .footer {
            background-color: #f9f9f9;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #f0f0f0;
        }
        
        .footer p {
            font-size: 13px;
            color: #999999;
            margin-bottom: 8px;
        }
        
        .footer-text {
            font-size: 13px;
            color: #999999;
            font-weight: 500;
        }
        
        .divider {
            height: 1px;
            background-color: #f0f0f0;
            margin: 20px 0;
        }
        
        .cta-button {
            display: inline-block;
            background-color: #1a1a1a;
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-top: 15px;
            transition: background-color 0.3s ease;
        }
        
        .cta-button:hover {
            background-color: #333333;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Order Confirmed</h1>
            <p>Thank you for your purchase!</p>
        </div>
        
        <!-- Content -->
        <div class="content">
            <!-- Greeting -->
            <div class="greeting">
                <h2>Hi {{ $order->user->name }},</h2>
                <p>Your order has been successfully placed and is being prepared for shipment.</p>
            </div>
            
            <!-- Order Info -->
            <div class="order-info">
                <div class="info-item">
                    <label>Order ID</label>
                    <value>#{{ $order->id }}</value>
                </div>
                <div class="info-item">
                    <label>Order Date</label>
                    <value>{{ $order->created_at->format('M d, Y') }}</value>
                </div>
                <div class="info-item">
                    <label>Status</label>
                    <value style="color: #22c55e;">Confirmed</value>
                </div>
            </div>
            
            <!-- Products Section -->
            <div class="section-title">Order Items</div>
            <div>
                @foreach($order->orderItems as $item)
                    <div class="product-item">
                        <!-- Added product image display -->
                        <div class="product-image">
                            @if($item->product->image)
                                <img src="{{ $item->product->image }}" alt="{{ $item->product->product_name }}" />
                            @else
                                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&h=200&fit=crop" alt="Product placeholder" />
                            @endif
                        </div>
                        
                        <div class="product-details">
                            <div>
                                <div class="product-name">{{ $item->product->product_name }}</div>
                                <div class="product-meta">Quantity: {{ $item->quantity }}</div>
                            </div>
                            <div class="product-price">${{ number_format($item->price * $item->quantity, 2) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Price Summary -->
            <div class="price-section">
                <div class="price-row">
                    <label>Subtotal</label>
                    <value>${{ number_format($order->total_orders, 2) }}</value>
                </div>
                <div class="price-row">
                    <label>Shipping</label>
                    <value>Free</value>
                </div>
                <div class="price-row total">
                    <label>Total</label>
                    <value>${{ number_format($order->total_orders, 2) }}</value>
                </div>
            </div>
            
            <!-- Shipping Address -->
            <div class="section-title">Shipping Address</div>
            <div class="shipping-section">
                <div class="address-box">
                    <strong>{{ $order->user->name }}</strong><br>
                    {{ $order->addresses->where('is_shipping', 1)->first()->street ?? $order->user->addresses->where('is_billing', 1)->first()->street }}<br>
                    {{ $order->addresses->where('is_shipping', 1)->first()->city ?? $order->user->addresses->where('is_billing', 1)->first()->city }}, 
                    {{ $order->addresses->where('is_shipping', 1)->first()->state ?? $order->user->addresses->where('is_billing', 1)->first()->state }} 
                    {{ $order->addresses->where('is_shipping', 1)->first()->postal_code ?? $order->user->addresses->where('is_billing', 1)->first()->postal_code }}<br>
                    {{ $order->addresses->where('is_shipping', 1)->first()->country ?? $order->user->addresses->where('is_billing', 1)->first()->country }}
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p class="footer-text">Questions? Contact our support team anytime.</p>
            <p class="footer-text">© 2025 Voxo. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
