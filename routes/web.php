<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/menu', function () {
    $meja = request('meja');
    $products = \App\Models\Product::all();

    return view('menu', compact('meja', 'products'));
});

Route::post('/order', function () {
    $data = request()->all();

    $order = Order::firstOrCreate(
        ['no_meja' => $data['no_meja'], 'status' => 'pending']
    );

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $data['product_id'],
        'qty' => $data['qty'] ?? 1
    ]);

    return response()->json(['success' => true]);
});