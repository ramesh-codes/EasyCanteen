<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\AdminFoodController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\StaffOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;


// Home Page
Route::get('/', function () {
    return redirect('/login');
});


// Authentication Routes
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'store']);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');


// ======================================
// STUDENT ROUTES
// ======================================

Route::middleware(['auth', 'role:student'])->group(function () {

    // Student Dashboard
   Route::get('/student/dashboard', function () {

    $userId = auth()->id();

    $totalOrders = \App\Models\Order::where('user_id', $userId)->count();

    $activeOrders = \App\Models\Order::where('user_id', $userId)
        ->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])
        ->count();

    $completedOrders = \App\Models\Order::where('user_id', $userId)
        ->where('status', 'completed')
        ->count();

    $latestOrder = \App\Models\Order::with(['orderItems.foodItem'])
        ->where('user_id', $userId)
        ->latest()
        ->first();

    return view('student.dashboard', compact(
        'totalOrders',
        'activeOrders',
        'completedOrders',
        'latestOrder'
    ));

});

    // Student Menu
    Route::get('/menu', [FoodController::class, 'index']);

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{id}', [CartController::class, 'add']);
    Route::patch('/cart/update/{id}', [CartController::class, 'update']);
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove']);

    // Checkout Routes
    Route::get('/checkout', [OrderController::class, 'checkout']);
    Route::post('/checkout', [OrderController::class, 'store']);

    // Order Confirmation Route
    Route::get('/student/orders', [OrderController::class, 'history']);
    Route::get('/student/orders/{id}', [OrderController::class, 'show']);

});


// ======================================
// STAFF ROUTES
// ======================================

Route::middleware(['auth', 'role:staff'])->group(function () {

    // Staff Dashboard
    Route::get('/staff/dashboard', function () {
        return view('staff.dashboard');
    });

    // Staff Order Management
    Route::get('/staff/orders', [StaffOrderController::class, 'index']);

    // Update Order Status
    Route::patch('/staff/orders/{id}/status', [StaffOrderController::class, 'updateStatus']);

    // Verify Payment
    Route::patch('/staff/orders/{id}/payment', [StaffOrderController::class, 'verifyPayment']);

});


// ======================================
// ADMIN ROUTES
// ======================================

Route::middleware(['auth', 'role:admin'])->group(function () {
// Admin Order Management
Route::get('/admin/orders', [StaffOrderController::class, 'index']);
Route::patch('/admin/orders/{id}/status', [StaffOrderController::class, 'updateStatus']);

Route::patch('/admin/orders/{id}/payment', [StaffOrderController::class, 'verifyPayment']);
    // Admin Sales Reports
Route::get('/admin/reports', function () {

    $totalOrders = \App\Models\Order::count();

    $todayOrders = \App\Models\Order::whereDate('created_at', today())->count();

    $completedOrders = \App\Models\Order::where('status', 'completed')->count();

    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();

    // Count only payments verified by staff
    $totalRevenue = \App\Models\Order::where('payment_status', 'paid')
        ->sum('total_amount');

    return view('admin.reports', compact(
        'totalOrders',
        'todayOrders',
        'completedOrders',
        'pendingOrders',
        'totalRevenue'
    ));
});

    // Admin Dashboard
   Route::get('/admin/dashboard', function () {

    $totalFoodItems = \App\Models\FoodItem::count();

    $totalCategories = \App\Models\Category::count();

    $totalOrders = \App\Models\Order::count();

    $totalStudents = \App\Models\User::where('role', 'student')->count();

    $totalRevenue = \App\Models\Order::where('payment_status', 'paid')
        ->sum('total_amount');

    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();

    return view('admin.dashboard', compact(
        'totalFoodItems',
        'totalCategories',
        'totalOrders',
        'totalStudents',
        'totalRevenue',
        'pendingOrders'
    ));

});


    // Food Management Routes
    Route::get('/admin/food', [AdminFoodController::class, 'index']);

    Route::get('/admin/food/create', [AdminFoodController::class, 'create']);

    Route::post('/admin/food', [AdminFoodController::class, 'store']);

    Route::get('/admin/food/{id}/edit', [AdminFoodController::class, 'edit']);

    Route::put('/admin/food/{id}', [AdminFoodController::class, 'update']);

    Route::delete('/admin/food/{id}', [AdminFoodController::class, 'destroy']);

    Route::patch('/admin/food/{id}/availability', [AdminFoodController::class, 'toggleAvailability']);


    // Category Management Routes
    Route::get('/admin/categories', [AdminCategoryController::class, 'index']);

    Route::get('/admin/categories/create', [AdminCategoryController::class, 'create']);

    Route::post('/admin/categories', [AdminCategoryController::class, 'store']);

    Route::get('/admin/categories/{id}/edit', [AdminCategoryController::class, 'edit']);

    Route::put('/admin/categories/{id}', [AdminCategoryController::class, 'update']);

    Route::delete('/admin/categories/{id}', [AdminCategoryController::class, 'destroy']);

    Route::patch('/admin/categories/{id}/status', [AdminCategoryController::class, 'toggleStatus']);

});