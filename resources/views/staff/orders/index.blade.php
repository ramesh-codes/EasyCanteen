<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - EasyCanteen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #222;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .order-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 12px;
        }

        .details {
            margin-top: 15px;
            line-height: 1.8;
        }

        .items {
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            margin-top: 12px;
        }

        select, button {
            padding: 9px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-top: 8px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .payment-button {
            background: #15803d;
        }

        .payment-button:hover {
            background: #166534;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
        }
    </style>
</head>

<body>
<div class="container">

    @php
        $dashboardUrl = auth()->user()->role === 'admin'
            ? '/admin/dashboard'
            : '/staff/dashboard';

        $orderBaseUrl = auth()->user()->role === 'admin'
            ? '/admin/orders/'
            : '/staff/orders/';
    @endphp

    <a href="{{ url($dashboardUrl) }}" class="back">
        ← Back to Dashboard
    </a>

    <h1>Order Management</h1>
    <p>View student orders and manage their status.</p>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-header">
                <div>
                    <h2>Pickup Token: {{ $order->pickup_token }}</h2>
                    <span>Order #{{ $order->id }}</span>
                </div>

                <div>
                    <span class="status">
                        Status: {{ $order->status }}
                    </span>
                </div>
            </div>

            <div class="details">
                <strong>Student:</strong> {{ $order->user->name }}<br>
                <strong>Email:</strong> {{ $order->user->email }}<br>
                <strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}<br>
                <strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}<br>
                <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}
            </div>

            <div class="items">
                <strong>Ordered Items:</strong>

                @foreach($order->orderItems as $item)
                    <p>
                        {{ $item->foodItem->name ?? 'Food item unavailable' }}
                        × {{ $item->quantity }}
                        — ₹{{ number_format($item->price * $item->quantity, 2) }}
                    </p>
                @endforeach

                <hr>

                <strong>
                    Total Amount: ₹{{ number_format($order->total_amount, 2) }}
                </strong>
            </div>

            <!-- Update Order Status -->
            <form action="{{ url($orderBaseUrl.$order->id.'/status') }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <label><strong>Update Order Status:</strong></label><br>

                <select name="status" required>
                    <option value="accepted" {{ $order->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ $order->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                    <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready for Pickup</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>

                <button type="submit">Update Status</button>
            </form>

            <!-- Verify Payment -->
            @if($order->payment_status !== 'paid')

                <form action="{{ url($orderBaseUrl.$order->id.'/payment') }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="payment-button">
                        Verify Payment
                    </button>
                </form>

            @else

                <p style="color:green;">
                    <strong>✓ Payment Verified</strong>
                </p>

            @endif

        </div>

    @empty

        <div class="empty">
            <h2>No Orders Yet</h2>
            <p>New student orders will appear here.</p>
        </div>

    @endforelse

</div>
</body>
</html>