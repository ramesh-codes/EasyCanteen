<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu - EasyCanteen</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }

        header {
            background: #166534;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 {
            margin: 0;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }

        input, select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        input {
            flex: 1;
            min-width: 0;
        }

        button {
            background: #166534;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #14532d;
        }

        .categories {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        .categories a {
            background: white;
            color: #166534;
            border: 1px solid #166534;
            padding: 10px 16px;
            border-radius: 20px;
            text-decoration: none;
        }

        .categories a:hover {
            background: #166534;
            color: white;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            margin-top: 25px;
        }

        .food-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            transition: 0.3s;
        }

        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        .food-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
            background: #e5e7eb;
        }

        .image-placeholder {
            width: 100%;
            height: 190px;
            background: #dcfce7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 65px;
        }

        .food-details {
            padding: 18px;
        }

        .food-card h3 {
            margin: 0 0 8px;
            font-size: 19px;
        }

        .price {
            color: #166534;
            font-size: 21px;
            font-weight: bold;
            margin: 15px 0;
        }

        .category-name {
            color: #777;
            font-size: 13px;
        }

        .food-description {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            min-height: 35px;
        }

        .food-card form button {
            width: 100%;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            margin-top: 20px;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 12px 18px;
            border-radius: 8px;
            margin: 15px 0;
            font-weight: bold;
            border: 1px solid #86efac;
        }

        @media (max-width: 500px) {
            .search-form {
                flex-direction: column;
            }

            header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>EasyCanteen</h2>

    <div>
        Welcome, {{ Auth::user()->name }} |
        <a href="/student/dashboard">Dashboard</a> |

        <a href="/cart" style="
            text-decoration: none;
            color: white;
            background: #14532d;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 8px;
        ">
            🛒 My Cart
            <span style="
                background: white;
                color: #166534;
                padding: 3px 8px;
                border-radius: 20px;
                font-size: 12px;
            ">
                {{ array_sum(array_column(session('cart', []), 'quantity')) }}
            </span>
        </a>

        <a href="/student/orders" style="
            text-decoration: none;
            color: white;
            background: #14532d;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 8px;
        ">
            📋 My Orders
        </a>
    </div>
</header>

<div class="container">

    <h1>Our Food Menu 🍽️</h1>

    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <p>Choose your favourite food from the canteen.</p>

    <form action="/menu" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Search food..."
            value="{{ request('search') }}"
        >

        <button type="submit">Search</button>
    </form>

    <h3>Food Categories</h3>

    <div class="categories">
        <a href="/menu">All Food</a>

        @foreach($categories as $category)
            <a href="/menu?category={{ $category->id }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <h2>Available Food</h2>

    @if($foods->count() > 0)

        <div class="food-grid">

            @foreach($foods as $food)

                <div class="food-card">

                    @if($food->image)
                        <img
                            src="{{ asset('storage/'.$food->image) }}"
                            alt="{{ $food->name }}"
                            class="food-image"
                        >
                    @else
                        <div class="image-placeholder">
                            🍽️
                        </div>
                    @endif

                    <div class="food-details">

                        <h3>{{ $food->name }}</h3>

                        <p class="category-name">
                            {{ $food->category->name }}
                        </p>

                        @if($food->description)
                            <p class="food-description">
                                {{ $food->description }}
                            </p>
                        @endif

                        <p class="price">
                            ₹{{ number_format($food->price, 2) }}
                        </p>

                        <form action="/cart/add/{{ $food->id }}" method="POST">
                            @csrf
                            <button type="submit">
                                🛒 Add to Cart
                            </button>
                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h3>No Food Items Found</h3>
            <p>Try another search or category.</p>
        </div>

    @endif

</div>

</body>
</html>