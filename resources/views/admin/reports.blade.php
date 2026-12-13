<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports | EasyCanteen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f0fdf4;
            color: #14532d;
        }

        header {
            background: #166534;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 24px;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #15803d;
            padding: 10px 16px;
            border-radius: 8px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #64748b;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            border-left: 5px solid #16a34a;
        }

        .card .icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .card .number {
            font-size: 30px;
            font-weight: bold;
            color: #166534;
        }

        .note {
            background: #dcfce7;
            border: 1px solid #86efac;
            padding: 18px;
            border-radius: 12px;
            margin-top: 25px;
            line-height: 1.7;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background: #166534;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }
    </style>
</head>

<body>

<header>
    <h2>🌿 EasyCanteen Admin</h2>

    <a href="{{ url('/admin/dashboard') }}">
        ← Back to Dashboard
    </a>
</header>

<div class="container">

    <div class="heading">
        <h1>📊 Sales Reports</h1>
        <p>Overview of EasyCanteen orders and verified payments.</p>
    </div>

    <div class="stats">

        <div class="card">
            <div class="icon">🛒</div>
            <h3>Total Orders</h3>
            <div class="number">{{ $totalOrders }}</div>
        </div>

        <div class="card">
            <div class="icon">📅</div>
            <h3>Today's Orders</h3>
            <div class="number">{{ $todayOrders }}</div>
        </div>

        <div class="card">
            <div class="icon">✅</div>
            <h3>Completed Orders</h3>
            <div class="number">{{ $completedOrders }}</div>
        </div>

        <div class="card">
            <div class="icon">⏳</div>
            <h3>Pending Orders</h3>
            <div class="number">{{ $pendingOrders }}</div>
        </div>

        <div class="card">
            <div class="icon">💰</div>
            <h3>Verified Revenue</h3>
            <div class="number">₹{{ number_format($totalRevenue, 2) }}</div>
        </div>

    </div>

    <div class="note">
        <strong>Payment Information</strong><br>
        Revenue includes only orders whose payments have been verified by staff.
        Cash and UPI payments remain pending until staff manually verifies them.
    </div>

    <a href="{{ url('/admin/dashboard') }}" class="back-btn">
        ← Return to Admin Dashboard
    </a>

</div>

<footer>
    © {{ date('Y') }} EasyCanteen | Admin Sales Reports
</footer>

</body>
</html>