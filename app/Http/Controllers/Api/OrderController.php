<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string'],

            'province_code' => ['required', 'regex:/^\d{2}$/'],
            'province_name' => ['required', 'string', 'max:100'],

            'city_code' => ['required', 'string', 'max:20'],
            'city_name' => ['required', 'string', 'max:100'],

            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'notes' => ['nullable', 'string'],
        ]);

        $order = Order::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil disimpan.',
            'data' => $order,
        ], 201);
    }
}