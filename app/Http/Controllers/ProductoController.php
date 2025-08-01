<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    // Método para listar todos los productos
    public function index() {
        // Obtener todos los productos de la base de datos
        $productos = Producto::all();
        // Devolverlos como JSON
        return response()->json($productos);
    }

    // Método para crear un nuevo producto
    public function store(Request $request) {
        // Validar datos recibidos
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'descripcion' => 'nullable|string',
        ]);

        // Crear producto con los datos validados
        $producto = Producto::create($validated);

        // Responder con el producto creado y código HTTP 201
        return response()->json($producto, 201);
    }
}
