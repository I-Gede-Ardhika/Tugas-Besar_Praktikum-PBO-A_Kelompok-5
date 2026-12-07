<?php

namespace App\Http\Controllers;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $service,
        private readonly OrderRepositoryInterface $orders,
    ) {
    }

    public function index(): JsonResponse
    {
        return response()->json(['data' => $this->orders->latestWithCustomer()]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => $this->orders->findOrFail($id)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id'        => ['required', 'integer', 'exists:customers,id'],
            'payment_method'     => ['required', Rule::enum(PaymentMethod::class)],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $order = $this->service->checkout(
            (int) $data['customer_id'],
            PaymentMethod::from($data['payment_method']),
            $data['items'],
        );

        return response()->json(['message' => 'Pesanan berhasil dibuat.', 'data' => $order], 201);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $order = $this->service->changeStatus($id, OrderStatus::from($data['status']));

        return response()->json(['message' => 'Status pesanan diperbarui.', 'data' => $order]);
    }
}
