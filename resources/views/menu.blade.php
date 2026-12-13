<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu | EasyCanteen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 20px;
        }

        header {
            background: #198754;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .category {
            margin-top: 30px;
        }

        .food-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .food-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .food-card h3 {
            margin-top: 0;
        }

        .price {
            color: #198754;
            font-weight: bold;
            font-size: 18px;
        }

        .empty {
            color: #777;
        }
    </style>
</head>

<body>

<header>
    <h1>🍽️ EasyCanteen</h1>
    <p>Order your favourite food from your campus canteen</p>
</header>

<h2>Welcome, {{ auth()->user()->name }}!</h2>

@foreach ($categories as $category)

    <section class="category">

        <h2>{{ $category->name }}</h2>

        <div class="food-container">

            @forelse ($category->foodItems as $food)

                <div class="food-card">

                    <h3>{{ $food->name }}</h3>

                    <p>{{ $food->description }}</p>

                    <p class="price">₹{{ number_format($food->price, 2) }}</p>

                </div>

            @empty

                <p class="empty">No food items available in this category.</p>

            @endforelse

        </div>

    </section>

@endforeach

</body>
</html>