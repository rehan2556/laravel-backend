<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
            padding: 40px 20px;
            color: #2c3e50;
        }

        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }

        /* Header Section */
        .invoice-header {
            background: linear-gradient(135deg, #1a472a 0%, #2d6a3e 100%);
            padding: 60px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .invoice-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .header-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .company-logo {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .invoice-label {
            text-align: right;
        }

        .invoice-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .invoice-date {
            font-size: 14px;
            opacity: 0.9;
        }

        /* Main Content */
        .invoice-content {
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1a472a;
            margin-bottom: 16px;
        }

        .billing-address,
        .shipping-address {
            line-height: 1.8;
            font-size: 14px;
            color: #555;
        }

        /* Items Table */
        .items-section {
            padding: 0 40px 40px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table thead {
            background: #f8f9fa;
            border-top: 2px solid #1a472a;
            border-bottom: 2px solid #1a472a;
        }

        .items-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #1a472a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .items-table td {
            padding: 16px;
            border-bottom: 1px solid #e8e8e8;
            font-size: 14px;
        }

        .items-table tbody tr:hover {
            background: #fafafa;
        }

        /* Add product image styling */
        .product-image-cell {
            width: 80px;
            text-align: center;
        }

        .product-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e8e8e8;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .product-details {
            flex: 1;
        }

        .text-right {
            text-align: right;
        }

        /* Summary Section */
        .summary-section {
            padding: 40px;
            background: #f8f9fa;
            border-top: 2px solid #e8e8e8;
        }

        .summary-rows {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 400px;
            margin-left: auto;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .summary-row label {
            color: #666;
            font-weight: 500;
        }

        .summary-row.total {
            font-size: 18px;
            font-weight: 700;
            color: #1a472a;
            padding-top: 12px;
            border-top: 2px solid #ddd;
        }

        .summary-row.total .amount {
            color: #1a472a;
            font-size: 24px;
        }

        /* Footer */
        .invoice-footer {
            padding: 30px 40px;
            background: white;
            border-top: 1px solid #e8e8e8;
            text-align: center;
            color: #999;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .invoice-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .header-content {
                flex-direction: column;
                gap: 20px;
            }

            .invoice-label {
                text-align: left;
            }

            .items-table {
                font-size: 12px;
            }

            .items-table th,
            .items-table td {
                padding: 12px;
            }

            /* Responsive product image sizing */
            .product-image {
                width: 50px;
                height: 50px;
            }

            .product-info {
                gap: 12px;
            }

            .summary-rows {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header" style="background-color:black">
            <div class="header-content">
                <div class="company-logo">Voxo</div>
                <div class="invoice-label">
                    <div class="invoice-number">Invoice #{{ $order->id }}</div>
                    <div class="invoice-date">{{ $order->created_at->format('Y-m-d') }}</div>
                </div>
            </div>
        </div>

        <!-- Addresses -->
        <!-- Addresses -->
        <div class="invoice-content">
            <div>
                <div class="section-title">Bill To</div>
                <div class="billing-address">

                    <strong>{{ $order->user->name }}</strong><br>
                    {{ $order->user->email }}<br>
                    {{ $shipping_address->street }}<br>
                    {{ $shipping_address->city }}, {{ $shipping_address->state }}<br>
                    {{ $shipping_address->country }}, {{ $shipping_address->postal_code }}
                </div>
            </div>
        </div>


        <!-- Items Table -->
        <div class="items-section">
            <div class="section-title">Items Ordered</div>
            <table class="items-table">
                <thead>
                    <tr>

                        <th>Product</th>
                        <th class="text-right">Quantity</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>

                        <td>{{ $item->product->product_name }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">${{ number_format($item->price, 2) }}</td>
                        <td class="text-right"><strong>${{ number_format($item->price * $item->quantity, 2) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="summary-section">
            <div class="summary-rows">
                <div class="summary-row total">
                    <label>Total Amount</label>
                    <span class="amount">${{ number_format($order->total_orders, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <p>Thank you for your business! Please contact us if you have any questions.</p>
            <p style="margin-top: 10px;">© 2025 Your Voxo. All rights reserved.</p>
        </div>
    </div>
</body>

</html>