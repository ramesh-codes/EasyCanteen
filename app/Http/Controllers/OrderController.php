<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Display checkout page
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Your cart is empty!');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('student.checkout', compact('cart', 'total'));
    }

    // Place student order
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,upi',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Your cart is empty!');
        }

        $foodItems = FoodItem::with('category')
            ->whereIn('id', array_keys($cart))
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->get()
            ->keyBy('id');

        if ($foodItems->count() !== count($cart)) {
            return redirect('/cart')->with(
                'error',
                'Some food items are no longer available.'
            );
        }

        $order = DB::transaction(function () use ($cart, $foodItems, $request) {

            $total = 0;

            foreach ($cart as $id => $item) {
                $food = $foodItems->get($id);
                $total += $food->price * $item['quantity'];
            }

            do {
                $token = 'EC' . strtoupper(Str::random(8));
            } while (Order::where('pickup_token', $token)->exists());

            $order = Order::create([
                'user_id' => Auth::id(),
                'pickup_token' => $token,
                'total_amount' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'notes' => $request->notes,
            ]);

            foreach ($cart as $id => $item) {
                $food = $foodItems->get($id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'food_item_id' => $food->id,
                    'quantity' => $item['quantity'],
                    'price' => $food->price,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect('/student/orders/' . $order->id)
            ->with('success', 'Your order has been placed successfully!');
    }
    public function history()
{
    $orders = Order::where('user_id', Auth::id())
        ->with(['orderItems.foodItem'])
        ->latest()
        ->get();

    return view('student.order-history', compact('orders'));
}

    // Display order confirmation
    public function show($id)
    {
        $order = Order::with(['orderItems.foodItem'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('student.order-confirmation', compact('order'));
    }
}