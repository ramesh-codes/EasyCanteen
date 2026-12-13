<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class StaffOrderController extends Controller
{
    // Display all student orders
    public function index()
    {
        $orders = Order::with(['user', 'orderItems.foodItem'])
            ->latest()
            ->get();

        return view('staff.orders.index', compact('orders'));
    }

    // Update order status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected,preparing,ready,completed',
        ]);

        $order = Order::findOrFail($id);

        $order->status = $request->status;
        $order->save();

        return redirect('/staff/orders')
            ->with('success', 'Order status updated successfully!');
    }

    // Verify student payment
    public function verifyPayment($id)
    {
        $order = Order::findOrFail($id);

        $order->payment_status = 'paid';
        $order->save();

        return redirect('/staff/orders')
            ->with('success', 'Payment verified successfully!');
    }
}