<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - EasyCanteen</title>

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
            max-width: 750px;
            margin: auto;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        h1 {
            color: #166534;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            gap: 10px;
        }

        .total {
            text-align: right;
            color: #166534;
            font-size: 22px;
            font-weight: bold;
            margin-top: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            background: #166534;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #14532d;
        }

        .back {
            color: #166534;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="/cart" class="back">← Back to Cart</a>

    <h1>Checkout 🛒</h1>
    <p>Review your order before placing it.</p>

    <div class="box">

        <h2>Order Summary</h2>

        @foreach($cart as $item)

            <div class="item">
                <span>
                    {{ $item['name'] }} × {{ $item['quantity'] }}
                </span>

                <strong>
                    ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                </strong>
            </div>

        @endforeach

        <div class="total">
            Total: ₹{{ number_format($total, 2) }}
        </div>

    </div>

    <div class="box">

        <h2>Payment Details</h2>

        <form action="/checkout" method="POST">

            @csrf

            <label for="payment_method">Choose Payment Method</label>

            <select name="payment_method" id="payment_method" required>
                <option value="">Select Payment Method</option>
                <option value="cash">Cash at Canteen Counter</option>
                <option value="upi">UPI Payment</option>
            </select>

            @error('payment_method')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="notes">Special Instructions (Optional)</label>

            <textarea
                name="notes"
                id="notes"
                rows="3"
                placeholder="Any special instructions?"
            >{{ old('notes') }}</textarea>

            @error('notes')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Place Order</button>

        </form>

    </div>

</div>

</body>
</html>