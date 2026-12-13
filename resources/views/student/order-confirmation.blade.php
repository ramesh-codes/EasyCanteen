<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - EasyCanteen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #198754;
            text-align: center;
        }

        .success {
            text-align: center;
            color: #198754;
            font-size: 18px;
        }

        .token {
            background: #e8f5e9;
            padding: 18px;
            text-align: center;
            border-radius: 8px;
            margin: 25px 0;
        }

        .token h2 {
            margin: 8px 0;
            color: #198754;
            letter-spacing: 2px;
        }

        .details {
            margin: 20px 0;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f4f6f8;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }

        .button {
            display: block;
            background: #198754;
            color: white;
            text-decoration: none;
            text-align: center;
            padding: 13px;
            border-radius: 7px;
            margin-top: 25px;
        }

        .button:hover {
            background: #146c43;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Order Placed Successfully!</h1>

    <p class="success">
        Thank you for ordering from EasyCanteen.
    </p>

    <div class="token">
        <p>Your Pickup Token</p>
        <h2>{{ $order->pickup_token }}</h2>
        <p>Show this token at the canteen counter.</p>
    </div>

    <div class="details">
        <p><strong>Order ID:</strong> {{ $order->id }}</p>

        <p><strong>Order Status:</strong>
            {{ ucfirst($order->status) }}
        </p>

        <p><strong>Payment Method:</strong>
            {{ strtoupper($order->payment_method) }}
        </p>

        <p><strong>Payment Status:</strong>
            {{ ucfirst($order->payment_status) }}
        </p>

        <p><strong>Order Date:</strong>
            {{ $order->created_at->format('d M Y, h:i A') }}
        </p>
    </div>

    <h3>Ordered Items</h3>

    <table>
        <thead>
            <tr>
                <th>Food Item</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->orderItems as $item)
                <tr>
                    <td>
                        {{ $item->foodItem->name ?? 'Food Item' }}
                    </td>

                    <td>{{ $item->quantity }}</td>

                    <td>
                        ₹{{ number_format($item->price * $item->quantity, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total: ₹{{ number_format($order->total_amount, 2) }}
    </div>

    @if($order->notes)
        <p><strong>Your Notes:</strong> {{ $order->notes }}</p>
    @endif

    <a href="/menu" class="button">Continue Shopping</a>

</div>

</body>
</html>