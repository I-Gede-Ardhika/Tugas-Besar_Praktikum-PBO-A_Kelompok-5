<?php

namespace App\Http\Controllers;

use App\Contracts\ProductRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->products->paginateWithCategory());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => $this->products->findOrFail($id)->load('category')]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:150'],
            'sku'         => ['required', 'string', 'max:50', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        return response()->json(['data' => $this->products->create($data)], 201);
    }
}
