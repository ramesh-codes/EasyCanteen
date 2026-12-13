<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | EasyCanteen</title>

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

        /* NAVBAR */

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
        }

        .logout-btn:hover {
            background: #14532d;
        }

        /* MAIN CONTAINER */

        .container {
            max-width: 1180px;
            margin: 40px auto;
            padding: 0 25px;
        }

        /* HERO */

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

        /* SECTION HEADING */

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

        /* CARDS */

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

        /* WORKFLOW */

        .workflow {
            margin-top: 35px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 27px;
        }

        .workflow h3 {
            color: #166534;
            margin-bottom: 20px;
            font-size: 17px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .step {
            background: #f0fdf4;
            border-radius: 10px;
            padding: 17px 12px;
            text-align: center;
        }

        .step-icon {
            font-size: 26px;
            margin-bottom: 9px;
        }

        .step strong {
            display: block;
            font-size: 13px;
            color: #166534;
        }

        .step span {
            font-size: 11px;
            color: #6b7280;
            display: block;
            margin-top: 5px;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #9ca3af;
            font-size: 12px;
            margin-top: 30px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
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

            .cards {
                grid-template-columns: 1fr;
            }

            .steps {
                grid-template-columns: 1fr 1fr;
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

            <a href="{{ url('/staff/orders') }}">Manage Orders</a>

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
                    👨‍🍳 CANTEEN STAFF PANEL
                </span>

                <h1>
                    Welcome, {{ auth()->user()->name }}! 👋
                </h1>

                <p>
                    Manage student orders, update preparation status
                    and verify payments. Keep the canteen running
                    smoothly and serve students faster.
                </p>

            </div>

            <div class="hero-icon">
                🍽️
            </div>

        </section>


        <!-- QUICK ACTIONS -->

        <div class="section-heading">

            <h2>Order Management</h2>

            <p>Manage and process student food orders.</p>

        </div>


        <section class="cards">

            <div class="card">

                <div class="card-icon">📦</div>

                <h3>Manage All Orders</h3>

                <p>
                    View incoming student orders, food details,
                    quantities and pickup tokens.
                </p>

                <a href="{{ url('/staff/orders') }}" class="card-btn">
                    Open Orders <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">🍳</div>

                <h3>Update Order Status</h3>

                <p>
                    Accept or reject orders and update their
                    preparation progress.
                </p>

                <a href="{{ url('/staff/orders') }}" class="card-btn">
                    Update Status <span>→</span>
                </a>

            </div>


            <div class="card">

                <div class="card-icon">💳</div>

                <h3>Verify Payments</h3>

                <p>
                    Check received cash or UPI payments and
                    manually update payment status.
                </p>

                <a href="{{ url('/staff/orders') }}" class="card-btn">
                    Verify Payment <span>→</span>
                </a>

            </div>

        </section>


        <!-- ORDER WORKFLOW -->

        <section class="workflow">

            <h3>📋 Order Processing Workflow</h3>

            <div class="steps">

                <div class="step">
                    <div class="step-icon">📝</div>
                    <strong>New Order</strong>
                    <span>Receive student order</span>
                </div>

                <div class="step">
                    <div class="step-icon">✅</div>
                    <strong>Accepted</strong>
                    <span>Confirm the order</span>
                </div>

                <div class="step">
                    <div class="step-icon">👨‍🍳</div>
                    <strong>Preparing</strong>
                    <span>Prepare food items</span>
                </div>

                <div class="step">
                    <div class="step-icon">🎉</div>
                    <strong>Ready</strong>
                    <span>Notify for pickup</span>
                </div>

            </div>

        </section>

    </main>


    <footer>
        © {{ date('Y') }} EasyCanteen. All rights reserved.
        <br><br>
        Smart Campus Food Ordering System
    </footer>

</body>
</html>