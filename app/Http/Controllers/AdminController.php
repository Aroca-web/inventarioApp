<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoEquipo;
use App\Models\Localidad;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Muestra el panel principal de administración.
     * Carga equipos, localidades, proveedores, usuarios y el registro de auditoría.
     */
    public function index()
    {
        $equipos = TipoEquipo::orderBy('name')->get();
        $localidades = Localidad::orderBy('name')->get();
        $proveedores = Proveedor::orderBy('name')->get();
        $usuarios = User::orderBy('name')->get();
        $activities = \Spatie\Activitylog\Models\Activity::with(['causer', 'subject'])->latest()->get();
        return view('admin', compact('equipos', 'localidades', 'proveedores', 'usuarios', 'activities'));
    }

    /**
     * Crea un nuevo tipo de equipo.
     */
    public function storeEquipo(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:tipo_equipos,name']);
        TipoEquipo::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'Equipo añadido');
    }

    /**
     * Actualiza un tipo de equipo existente.
     */
    public function updateEquipo(Request $request, $id)
    {
        $equipo = TipoEquipo::findOrFail($id);
        $request->validate([
            'name' => 'required|string|unique:tipo_equipos,name,' . $id . ',id'
        ]);
        $equipo->update(['name' => $request->name]);
        return redirect()->back()->with('success', 'Equipo actualizado');
    }

    /**
     * Elimina un tipo de equipo.
     */
    public function destroyEquipo($id)
    {
        TipoEquipo::destroy($id);
        return redirect()->back()->with('success', 'Equipo eliminado');
    }

    /**
     * Crea una nueva localidad y le asocia una provincia.
     */
    public function storeLocalidad(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:localidads,name',
            'provincia' => 'required|string'
        ]);
        Localidad::create([
            'name' => $request->name,
            'provincia' => $request->provincia
        ]);
        return redirect()->back()->with('success', 'Localidad añadida');
    }

    /**
     * Actualiza el nombre o la provincia de una localidad existente.
     */
    public function updateLocalidad(Request $request, $id)
    {
        $localidad = Localidad::findOrFail($id);
        $request->validate([
            'name' => 'required|string|unique:localidads,name,' . $id . ',id',
            'provincia' => 'required|string'
        ]);
        $localidad->update([
            'name' => $request->name,
            'provincia' => $request->provincia
        ]);
        return redirect()->back()->with('success', 'Localidad actualizada');
    }

    /**
     * Elimina una localidad.
     */
    public function destroyLocalidad($id)
    {
        Localidad::destroy($id);
        return redirect()->back()->with('success', 'Localidad eliminada');
    }

    /**
     * Añade un nuevo proveedor al sistema.
     */
    public function storeProveedor(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:proveedors,name']);
        Proveedor::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'Proveedor añadido');
    }

    /**
     * Actualiza el nombre de un proveedor existente.
     */
    public function updateProveedor(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $request->validate([
            'name' => 'required|string|unique:proveedors,name,' . $id . ',id'
        ]);
        $proveedor->update(['name' => $request->name]);
        return redirect()->back()->with('success', 'Proveedor actualizado');
    }

    /**
     * Elimina un proveedor del sistema.
     */
    public function destroyProveedor($id)
    {
        Proveedor::destroy($id);
        return redirect()->back()->with('success', 'Proveedor eliminado');
    }

    /**
     * Registra un nuevo usuario en la aplicación (encriptando su contraseña).
     * Permite asignar roles (user o super_admin).
     */
    public function storeUsuario(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:user,super_admin',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->back()->with('success', 'Usuario añadido');
    }

    /**
     * Actualiza los datos de un usuario.
     * Solo modifica la contraseña si se proporciona una nueva.
     */
    public function updateUsuario(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id . ',id',
            'password' => 'nullable|string|min:8',
            'role' => 'required|string|in:user,super_admin',
        ]);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $usuario->update($data);
        return redirect()->back()->with('success', 'Usuario actualizado');
    }

    /**
     * Elimina un usuario del sistema.
     */
    public function destroyUsuario($id)
    {
        User::destroy($id);
        return redirect()->back()->with('success', 'Usuario eliminado');
    }
}