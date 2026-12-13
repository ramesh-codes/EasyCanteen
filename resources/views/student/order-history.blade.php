<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | EasyCanteen</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f8f5;
            color: #222;
        }

        nav {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            color: #16834a;
            font-size: 24px;
            font-weight: 800;
        }

        nav a {
            color: #333;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-left: 18px;
        }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 35px auto;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #777;
            font-size: 14px;
        }

        .order-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 18px;
        }

        .token {
            color: #16834a;
            font-size: 19px;
            font-weight: 800;
        }

        .status {
            padding: 8px 14px;
            background: #eaf7ef;
            color: #16834a;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 20px 0;
        }

        .detail p {
            color: #777;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail strong {
            font-size: 14px;
        }

        .progress-title {
            font-size: 15px;
            margin: 12px 0 20px;
        }

        .progress {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 25px 5px 30px;
        }

        .progress::before {
            content: "";
            position: absolute;
            height: 4px;
            background: #e5e5e5;
            top: 12px;
            left: 0;
            right: 0;
        }

        .step {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 20%;
            font-size: 11px;
            color: #999;
        }

        .circle {
            width: 27px;
            height: 27px;
            border-radius: 50%;
            background: #e5e5e5;
            margin: 0 auto 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-weight: 700;
        }

        .step.active {
            color: #16834a;
            font-weight: 700;
        }

        .step.active .circle {
            background: #16834a;
        }

        .items {
            border-top: 1px solid #eee;
            padding-top: 18px;
            margin-bottom: 18px;
        }

        .items h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .items p {
            color: #666;
            font-size: 13px;
            line-height: 1.9;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .total {
            color: #16834a;
            font-size: 19px;
            font-weight: 800;
        }

        .details-btn {
            background: #16834a;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .rejected {
            background: #fff0f0;
            color: #c0392b;
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            margin: 15px 0;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            border-radius: 15px;
            text-align: center;
        }

        .empty h2 {
            margin-bottom: 10px;
        }

        .empty p {
            color: #777;
            margin-bottom: 20px;
        }

        .empty a {
            background: #16834a;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        @media(max-width: 650px) {
            .container {
                width: 93%;
            }

            .order-details {
                grid-template-columns: repeat(2, 1fr);
            }

            .step {
                font-size: 9px;
            }

            .order-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">🍽️ EasyCanteen</div>

    <div>
        <a href="/student/dashboard">Dashboard</a>
        <a href="/menu">Food Menu</a>
        <a href="/cart">My Cart</a>
    </div>
</nav>

<div class="container">

    <div class="heading">
        <h1>📦 My Orders</h1>
        <p>Track your food orders and check their current status.</p>
    </div>

    @forelse($orders as $order)

        @php
            $statuses = ['pending', 'accepted', 'preparing', 'ready', 'completed'];

            $currentStatus = array_search($order->status, $statuses);

            if ($currentStatus === false) {
                $currentStatus = -1;
            }
        @endphp

        <div class="order-card">

            <div class="order-header">
                <div>
                    <div class="token">
                        {{ $order->pickup_token }}
                    </div>

                    <small style="color:#888;">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </small>
                </div>

                <span class="status">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="order-details">

                <div class="detail">
                    <p>Total Amount</p>
                    <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                </div>

                <div class="detail">
                    <p>Payment Method</p>
                    <strong>{{ strtoupper($order->payment_method) }}</strong>
                </div>

                <div class="detail">
                    <p>Payment Status</p>
                    <strong>{{ ucfirst($order->payment_status) }}</strong>
                </div>

            </div>

            @if($order->status === 'rejected')

                <div class="rejected">
                    Your order has been rejected. Please contact the canteen staff for assistance.
                </div>

            @else

                <h3 class="progress-title">Order Progress</h3>

                <div class="progress">

                    @foreach($statuses as $index => $status)

                        <div class="step {{ $currentStatus >= $index ? 'active' : '' }}">

                            <div class="circle">
                                {{ $currentStatus >= $index ? '✓' : '' }}
                            </div>

                            {{ ucfirst($status) }}

                        </div>

                    @endforeach

                </div>

            @endif

            <div class="items">
                <h3>Ordered Items</h3>

                @foreach($order->orderItems as $item)
                    <p>
                        {{ $item->foodItem->name ?? 'Food item unavailable' }}
                        × {{ $item->quantity }}
                        — ₹{{ number_format($item->price * $item->quantity, 2) }}
                    </p>
                @endforeach

            </div>

            <div class="footer">

                <div class="total">
                    Total: ₹{{ number_format($order->total_amount, 2) }}
                </div>

                <a href="/student/orders/{{ $order->id }}" class="details-btn">
                    View Details →
                </a>

            </div>

        </div>

    @empty

        <div class="empty">
            <h2>🍽️ No Orders Yet</h2>
            <p>You haven't placed any food orders yet.</p>
            <a href="/menu">Explore Food Menu</a>
        </div>

    @endforelse

</div>

</body>
</html>