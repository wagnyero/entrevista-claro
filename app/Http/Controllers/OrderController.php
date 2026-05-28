<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) 
    {
    }

    public function index()
    {
        $orders = Order::all();

        return response()->json($orders->map(function ($order) {
            return [
                'id' => $order->id,
                'user' => $order->user->name,
                'total' => $order->items->sum('price')
            ];
        }));
    }

    public function store(
        StoreOrderRequest $request
    ): JsonResponse {

        $order = $this->orderService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Order created successfully',
            'data' => new OrderResource($order)
        ], 201);
    }
}