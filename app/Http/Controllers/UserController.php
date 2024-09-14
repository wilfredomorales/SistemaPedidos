<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Supervisora;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
     public function index()
    {
        $users = User::all();
        return view('operaciones.usuarios', compact('users'));
    }

    public function create()
    {
        return view('operaciones.crearusuario');
    }

    public function store(Request $request)
    {

        // Mostrar todos los datos que llegan en el request
        //dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => ['required', 'exists:roles,id'], // Validar que el role_id sea válido
        ]);

        if ($request->role_id==2) {
            // Crear una nueva supervisora usando el nombre del request
            $supervisora = Supervisora::create([
                'nombre' => $request->name, // O el campo que corresponda al nombre
            ]);

            User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id, // Asignar el role_id
            'id_userp' => $supervisora->id,
            ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado exitosamente.');    
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id, // Asignar el role_id
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function edit(User $user)
    {
        return view('operaciones.editarusuario', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => ['required', 'exists:roles,id'], // Validar que el role_id sea válido
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
             'role_id' => 1 // Asignar el role_id
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado exitosamente.');
    }
}
