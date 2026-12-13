<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - EasyCanteen</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #222;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            color: #166534;
        }

        .cart-item {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .price {
            color: #166534;
            font-weight: bold;
        }

        input {
            width: 65px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            background: #166534;
            color: white;
            cursor: pointer;
        }

        .remove {
            background: #dc2626;
        }

        .total {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: right;
        }

        .success {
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

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 10px;
        }

        a {
            color: #166534;
            text-decoration: none;
        }

        .checkout-btn {
            display: inline-block;
            background: #166534;
            color: white;
            padding: 14px 25px;
            border-radius: 7px;
            margin-top: 15px;
            font-weight: bold;
        }

        .checkout-btn:hover {
            background: #14532d;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="/menu">← Continue Shopping</a>

    <h1>🛒 My Shopping Cart</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if(count($cart) > 0)

        @foreach($cart as $id => $item)

            <div class="cart-item">

                <div>
                    <h3>{{ $item['name'] }}</h3>

                    <p>Price: ₹{{ number_format($item['price'], 2) }}</p>

                    <p class="price">
                        Subtotal: ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                    </p>
                </div>

                <div>

                    <form action="/cart/update/{{ $id }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <label>Quantity:</label>

                        <input
                            type="number"
                            name="quantity"
                            value="{{ $item['quantity'] }}"
                            min="1"
                            max="50"
                            required
                        >

                        <button type="submit">Update</button>
                    </form>

                    <form action="/cart/remove/{{ $id }}" method="POST" style="margin-top:10px;">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="remove">
                            Remove
                        </button>
                    </form>

                </div>

            </div>

        @endforeach

        <div class="total">

            <h2>
                Total Amount: ₹{{ number_format($total, 2) }}
            </h2>

            <a href="/checkout" class="checkout-btn">
                Proceed to Checkout →
            </a>

        </div>

    @else

        <div class="empty">
            <h2>Your Cart is Empty!</h2>
            <p>Add some delicious food from our menu.</p>
            <a href="/menu">Browse Food Menu</a>
        </div>

    @endif

</div>

</body>
</html>