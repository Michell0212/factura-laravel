<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura'); // muestra el formulario
    }

    public function calcular(Request $request)
    {
        // Validar los datos
        $request->validate([
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0|max:100',
        ]);

        // Obtener datos
        $cliente = $request->cliente;
        $producto = $request->producto;
        $cantidad = $request->cantidad;
        $precio = $request->precio;
        $iva = $request->iva ?? 12; // Si no se ingresa IVA, se asume 12%

        // Calcular valores
        $subtotal = $cantidad * $precio;
        $valorIva = $subtotal * ($iva / 100);
        $total = $subtotal + $valorIva;

        // Enviar los datos a la vista
        return view('resultado', compact(
            'cliente', 'producto', 'cantidad', 'precio', 'subtotal', 'iva', 'valorIva', 'total'
        ));
    }
}
