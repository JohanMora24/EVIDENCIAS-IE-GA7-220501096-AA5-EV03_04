<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Registro básico sin validaciones complejas
    public function register(Request $request)
    {
        // Crear el cliente directamente (se asume que se envían los campos correctos)
        $cliente = Cliente::create([
            'Id_Cliente' => $request->input('Id_Cliente'),
            'Nombre_Cliente' => $request->input('Nombre_Cliente'),
            'Telefono_Cliente' => $request->input('Telefono_Cliente'),
            'Email_Cliente' => $request->input('Email_Cliente'),
            'Direccion_Cliente' => $request->input('Direccion_Cliente'),
            'Id_Vendedor' => $request->input('Id_Vendedor'),
            'Contrasena' => Hash::make($request->input('Contrasena')),
        ]);

        return response()->json([
            'message' => 'Registro exitoso',
            'cliente' => $cliente
        ], 201);
    }

    public function login(Request $request)
    {
        $cliente = Cliente::where('Id_Cliente', $request->input('Id_Cliente'))->first();

        if (! $cliente || ! Hash::check($request->input('Contrasena'), $cliente->Contrasena)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        return response()->json([
            'message' => 'Login exitoso',
            'cliente' => $cliente
        ]);
    }
}
