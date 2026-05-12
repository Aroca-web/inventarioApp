<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class InventarioController extends Controller
{
    /**
     * Muestra la vista principal del inventario.
     */
    public function index()
    {
        return view('inventario.index');
    }

    /**
     * Guarda un nuevo registro de inventario desde el formulario web.
     */
    public function store(Request $request)
    {
        $inventario = new InventarioModel();
        $inventario->nombre = $request->input('nombre');
        $inventario->tipo = $request->input('tipo');
        $inventario->cantidad = $request->input('cantidad');
        $inventario->serial = $request->input('serial');
        $inventario->estado = $request->input('estado');
        $inventario->localidad = $request->input('localidad');
        $inventario->f_compra = $request->input('f_compra');
        $inventario->save();
        return redirect()->route('inventario');

    }

    /**
     * Muestra la vista de perfil de usuario.
     */
    public function profile()
    {
        $users = User::all();
        return view('profile', compact('users'));
    }

    /**
     * Muestra el formulario de edición para un inventario específico.
     */
    public function edit($id)
    {
        $inventario = InventarioModel::find($id);
        return view('inventario.edit', compact('inventario'));
    }

    /**
     * Actualiza un registro de inventario a través de una petición web.
     */
    public function update(Request $request, $id)
    {
        $inventario = InventarioModel::find($id);
        $inventario->nombre = $request->input('nombre');
        $inventario->tipo = $request->input('tipo');
        $inventario->cantidad = $request->input('cantidad');
        $inventario->serial = $request->input('serial');
        $inventario->estado = $request->input('estado');
        $inventario->localidad = $request->input('localidad');
        $inventario->f_compra = $request->input('f_compra');
        $inventario->save();
        return redirect()->route('inventario');
    }

    /**
     * Elimina un registro de inventario específico desde la vista web.
     */
    public function delete($id)
    {
        $inventario = InventarioModel::find($id);
        $inventario->delete();
        return redirect()->route('inventario');
    }
}