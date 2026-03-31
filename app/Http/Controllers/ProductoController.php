<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();

        return view('productos/index', ['productos' => $productos ]);
    }

    public function create()
    {
        return view('productos/formulario');
    }

    public function store(Request $request)
    {
        Producto::create([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'precio' => $request->input('precio'),
            'stock' => $request->input('stock'),
        ]);

        return redirect('/productos');
    }

    public function edit($id)
    {
        $producto = Producto::find($id);

        return view('productos/formulario', ['producto' => $producto]);
    }

    public function update($id, Request $request)
    {
        $producto = Producto::find($id);
        $producto->update([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'precio' => $request->input('precio'),
            'stock' => $request->input('stock'),
        ]);

        return redirect('/productos');
    }
}
