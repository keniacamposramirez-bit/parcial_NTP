<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Http\Requests\ProductoRequest;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    public function index(): JsonResponse
    {
        $productos = Producto::with(['marca', 'categoria', 'proveedor'])->orderBy('nombre')->get();
        return response()->json([
            'success' => true,
            'data' => $productos
        ]);
    }

    public function store(ProductoRequest $request): JsonResponse
    {
        $producto = Producto::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Producto creado exitosamente',
            'data' => $producto->load(['marca', 'categoria', 'proveedor'])
        ], 201);
    }

    public function show(Producto $producto): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $producto->load(['marca', 'categoria', 'proveedor'])
        ]);
    }

    public function update(ProductoRequest $request, Producto $producto): JsonResponse
    {
        $producto->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado exitosamente',
            'data' => $producto->load(['marca', 'categoria', 'proveedor'])
        ]);
    }

    public function destroy(Producto $producto): JsonResponse
    {
        $producto->delete();
        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado exitosamente'
        ]);
    }
}