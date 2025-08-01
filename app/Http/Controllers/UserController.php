<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function register(Request $request)
    {
        return response()->json(['message' => 'Usuario registrado']);
    }

    public function login(Request $request)
    {
        return response()->json(['message' => 'Usuario autenticado']);
    }

    public function index()
    {
        return response()->json(['message' => 'Listado de usuarios']);
    }

    public function logout()
    {
        return response()->json(['message' => 'Sesión cerrada']);
    }
}
