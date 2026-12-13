<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | EasyCanteen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f6f8f6;
            color: #1f2937;
        }

        .navbar {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #166534;
            letter-spacing: -1px;
        }

        .logo span {
            color: #f59e0b;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right a {
            text-decoration: none;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-right a:hover {
            color: #16a34a;
        }

        .logout-btn {
            background: #166534;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: #14532d;
        }

        .container {
            max-width: 1180px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .hero {
            background: linear-gradient(120deg, #14532d, #166534, #15803d);
            border-radius: 20px;
            padding: 50px;
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 245px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-tag {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 14px;
            font-weight: 800;
        }

        .hero p {
            color: #dcfce7;
            font-size: 14px;
            line-height: 1.8;
            max-width: 560px;
        }

        .hero-icon {
            font-size: 95px;
            position: relative;
            z-index: 2;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            right: 65px;
            top: -110px;
        }

        .section-heading {
            margin: 42px 0 22px;
        }

        .section-heading h2 {
            font-size: 23px;
            color: #111827;
            margin-bottom: 8px;
        }

        .section-heading p {
            font-size: 14px;
            color: #6b7280;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            background: #dcfce7;
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .stat-info h3 {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 9px;
            font-weight: 600;
        }

        .stat-info h2 {
            font-size: 27px;
            color: #166534;
            font-weight: 800;
        }

        /* ADMIN CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 28px;
            min-height: 260px;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.07);
            border-color: #bbf7d0;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            background: #dcfce7;
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 27px;
            margin-bottom: 22px;
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #111827;
        }

        .card p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
            flex-grow: 1;
        }

        .card-btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #166534;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .card-btn:hover {
            background: #14532d;
        }

        .info-box {
            margin-top: 35px;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            padding: 24px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-icon {
            font-size: 28px;
        }

        .info-box h3 {
            font-size: 15px;
            color: #166534;
            margin-bottom: 6px;
        }

        .info-box p {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #9ca3af;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 800px) {
            .cards, .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero-icon {
                font-size: 70px;
            }
        }

        @media (max-width: 550px) {
            .navbar {
                padding: 15px 5%;
            }

            .nav-right a {
                display: none;
            }

            .logo {
                font-size: 21px;
            }

            .container {
                margin-top: 25px;
                padding: 0 16px;
            }

            .hero {
                padding: 35px 25px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .hero-icon {
                display: none;
            }

            .cards, .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="logo">
            Easy<span>Canteen.</span>
        </div>

        <div class="nav-right">

            <a href="{{ url('/admin/food') }}">Food Management</a>

            <a href="{{ url('/admin/categories') }}">Categories</a>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout ↗
                </button>
            </form>

        </div>

    </nav>


    <main class="container">

        <!-- WELCOME BANNER -->

        <section class="hero">

            <div class="hero-content">

                <span class="hero-tag">
                    ⚙️ ADMINISTRATOR PANEL
                </span>

                <h1>
                    Welcome, {{ auth()->user()->name }}! 👋
                </h1>

                <p>
                    Manage your campus canteen from one place.
                    Control food items, organize categories,
                    monitor orders and keep everything running smoothly.
                </p>

            </div>

            <div class="hero-icon">
                🏢
            </div>

        </section>


        <!-- LIVE STATISTICS -->

        <div class="section-heading">

            <h2>Dashboard Overview</h2>

            <p>Live statistics from your EasyCanteen database.</p>

        </div>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">🍔</div>
                <div class="stat-info">
                    <h3>Total Food Items</h3>
                    <h2>{{ $totalFoodItems }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📂</div>
                <div class="stat-info">
                    <h3>Total Categories</h3>
                    <h2>{{ $totalCategories }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <h2>{{ $totalOrders }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🎓</div>
                <div class="stat-info">
                    <h3>Total Students</h3>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3>Total Revenue</h3>
                    <h2>₹{{ number_format($totalRevenue, 2) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-info">
                    <h3>Pending Orders</h3>
                    <h2>{{ $pendingOrders }}</h2>
                </div>
            </div>

        </section>


        <!-- ADMIN QUICK ACTIONS -->

        <div class="section-heading">

            <h2>Administration</h2>

            <p>Manage and monitor your EasyCanteen system.</p>

        </div>


        <section class="cards">

            <div class="card">

                <div class="card-icon">🍔</div>

                <h3>Food Management</h3>

                <p>
                    Add new food items, update prices,
                    edit details and manage food availability.
                </p>

                <a href="{{ url('/admin/food') }}" class="card-btn">
                    Manage Food <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">📂</div>

                <h3>Category Management</h3>

                <p>
                    Create food categories, edit category names
                    and control their active status.
                </p>

                <a href="{{ url('/admin/categories') }}" class="card-btn">
                    Manage Categories <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">📦</div>

                <h3>Order Management</h3>

                <p>
                    View student orders, pickup tokens,
                    payment information and order progress.
                </p>

                <a href="{{ url('/admin/orders') }}" class="card-btn">
                    View Orders <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">📊</div>

                <h3>Sales Reports</h3>

                <p>
                    Review total orders, completed orders,
                    pending orders and verified revenue.
                </p>

                <a href="{{ url('/admin/reports') }}" class="card-btn">
                    View Sales Reports <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">✅</div>

                <h3>Food Availability</h3>

                <p>
                    Keep the menu updated by marking food items
                    available or sold out.
                </p>

                <a href="{{ url('/admin/food') }}" class="card-btn">
                    Update Availability <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">⚙️</div>

                <h3>System Categories</h3>

                <p>
                    Organize your canteen menu and maintain
                    active and inactive food categories.
                </p>

                <a href="{{ url('/admin/categories') }}" class="card-btn">
                    Manage System <span>→</span>
                </a>

            </div>

        </section>


        <!-- INFORMATION BOX -->

        <div class="info-box">

            <div class="info-icon">💡</div>

            <div>
                <h3>Administrator Control Center</h3>

                <p>
                    Keep food information accurate, manage categories
                    and monitor canteen operations through your
                    EasyCanteen administration panel.
                </p>
            </div>

        </div>

    </main>


    <!-- FOOTER -->

    <footer>
        © {{ date('Y') }} EasyCanteen. All rights reserved.
        <br><br>
        Smart Campus Food Ordering System
    </footer>

</body>
</html>