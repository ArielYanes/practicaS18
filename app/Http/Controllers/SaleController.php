<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $product = \App\Models\Product::lockForUpdate()->findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                DB::rollBack();
                return response()->json(['message' => 'Stock insuficiente.'], 400);
            }

            // Reducir stock
            $product->stock -= $validated['quantity'];
            $product->save();

            // Registrar venta
            $total = $product->price * $validated['quantity'];
            $sale = Sale::create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'total' => $total,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Venta registrada con éxito.',
                'sale' => $sale,
                'product' => $product
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al procesar la venta.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }
}
