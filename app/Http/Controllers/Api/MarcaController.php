<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Http\Requests\MarcaRequest;
use Illuminate\Http\JsonResponse;

class MarcaController extends Controller
{
    public function index(): JsonResponse
    {
        $marcas = Marca::orderBy('nombre')->get();
        return response()->json([
            'success' => true,
            'data' => $marcas
        ]);
    }

    public function store(MarcaRequest $request): JsonResponse
    {
        $marca = Marca::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Marca creada exitosamente',
            'data' => $marca
        ], 201);
    }

    public function show(Marca $marca): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $marca
        ]);
    }

    public function update(MarcaRequest $request, Marca $marca): JsonResponse
    {
        $marca->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Marca actualizada exitosamente',
            'data' => $marca
        ]);
    }

    public function destroy(Marca $marca): JsonResponse
    {
        $marca->delete();
        return response()->json([
            'success' => true,
            'message' => 'Marca eliminada exitosamente'
        ]);
    }
}