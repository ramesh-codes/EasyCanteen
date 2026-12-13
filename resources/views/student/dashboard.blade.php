<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | EasyCanteen</title>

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
            font-size: 25px;
            font-weight: 800;
            color: #16834a;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
            font-weight: 600;
        }

        .logout-btn {
            background: #eaf7ef;
            color: #16834a !important;
            padding: 10px 17px;
            border-radius: 8px;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .hero {
            background: linear-gradient(120deg, #16834a, #31b76c);
            color: white;
            padding: 40px;
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .hero h1 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 15px;
            line-height: 1.7;
        }

        .section-title {
            font-size: 21px;
            margin: 30px 0 18px;
            color: #222;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            border-left: 5px solid #16834a;
        }

        .stat-card p {
            color: #777;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 30px;
            color: #16834a;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            padding: 27px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card .icon {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .card p {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            background: #16834a;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .latest-order {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .order-top h3 {
            color: #16834a;
        }

        .status {
            background: #eaf7ef;
            color: #16834a;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .order-info p, .order-items p {
            color: #555;
            font-size: 14px;
            line-height: 1.8;
        }

        .order-items {
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-bottom: 18px;
        }

        .order-items h4 {
            margin-bottom: 8px;
        }

        .details-btn {
            display: inline-block;
            background: #16834a;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .empty-order {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            color: #777;
        }

        .empty-order a {
            display: inline-block;
            margin-top: 15px;
            background: #16834a;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
        }

        .info-box {
            background: #eaf7ef;
            padding: 25px;
            border-radius: 14px;
            margin-top: 30px;
            color: #176b3e;
        }

        .info-box h3 {
            margin-bottom: 8px;
        }

        .info-box p {
            font-size: 14px;
            line-height: 1.7;
        }

        @media(max-width: 800px) {
            .stats-grid, .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 550px) {
            .container {
                width: 92%;
            }

            .hero {
                padding: 28px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .stats-grid, .cards, .order-info {
                grid-template-columns: 1fr;
            }

            nav {
                padding: 16px 5%;
            }

            .nav-links {
                gap: 13px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">🍽️ EasyCanteen</div>

    <div class="nav-links">
        <a href="/menu">Food Menu</a>
        <a href="/student/orders">My Orders</a>

        <a href="/cart">
            My Cart
            ({{ array_sum(array_column(session('cart', []), 'quantity')) }})
        </a>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="logout-btn" style="border: none; cursor: pointer;">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container">

    <!-- Welcome Section -->
    <div class="hero">
        <h1>Hello, {{ auth()->user()->name }}! 👋</h1>
        <p>
            Welcome to EasyCanteen. Order your favourite food online
            and skip the long canteen queues!
        </p>
    </div>

    <!-- Student Statistics -->
    <h2 class="section-title">📊 Your Activity</h2>

    <div class="stats-grid">

        <div class="stat-card">
            <p>Total Orders</p>
            <h2>{{ $totalOrders }}</h2>
        </div>

        <div class="stat-card">
            <p>Active Orders</p>
            <h2>{{ $activeOrders }}</h2>
        </div>

        <div class="stat-card">
            <p>Completed Orders</p>
            <h2>{{ $completedOrders }}</h2>
        </div>

    </div>

    <!-- Quick Actions -->
    <h2 class="section-title">What would you like to do?</h2>

    <div class="cards">

        <div class="card">
            <div class="icon">🍔</div>
            <h3>Explore Food Menu</h3>
            <p>Browse delicious food items available in the college canteen.</p>
            <a href="/menu">Browse Menu →</a>
        </div>

        <div class="card">
            <div class="icon">🛒</div>
            <h3>My Shopping Cart</h3>
            <p>View your selected food items and proceed to checkout.</p>
            <a href="/cart">Open Cart →</a>
        </div>

        <div class="card">
            <div class="icon">📦</div>
            <h3>My Orders</h3>
            <p>Track your order status and view your previous orders.</p>
            <a href="/student/orders">View Orders →</a>
        </div>

    </div>

    <!-- Latest Order -->
    <h2 class="section-title">🕒 Latest Order</h2>

    @if($latestOrder)

        <div class="latest-order">

            <div class="order-top">
                <h3>Pickup Token: {{ $latestOrder->pickup_token }}</h3>

                <span class="status">
                    {{ $latestOrder->status }}
                </span>
            </div>

            <div class="order-info">
                <p>
                    <strong>Order Date:</strong><br>
                    {{ $latestOrder->created_at->format('d M Y, h:i A') }}
                </p>

                <p>
                    <strong>Total Amount:</strong><br>
                    ₹{{ number_format($latestOrder->total_amount, 2) }}
                </p>
            </div>

            <div class="order-items">
                <h4>Ordered Items</h4>

                @foreach($latestOrder->orderItems as $item)
                    <p>
                        {{ $item->foodItem->name ?? 'Food item unavailable' }}
                        × {{ $item->quantity }}
                    </p>
                @endforeach
            </div>

            <a href="/student/orders/{{ $latestOrder->id }}" class="details-btn">
                View Order Details →
            </a>

        </div>

    @else

        <div class="empty-order">
            <h3>No Orders Yet 🍽️</h3>
            <p>You haven't placed any orders. Explore the food menu to get started!</p>

            <a href="/menu">Explore Food Menu →</a>
        </div>

    @endif

    <!-- Information Section -->
    <div class="info-box">
        <h3>⚡ Skip the Queue, Save Your Time!</h3>
        <p>
            EasyCanteen allows you to order food online, select your payment
            method, receive a unique pickup token and collect your food
            without waiting in long queues.
        </p>
    </div>

</div>

</body>
</html>