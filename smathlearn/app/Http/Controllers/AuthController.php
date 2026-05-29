<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
// Importamos el controlador nativo de Laravel directamente para evitar fallas de rutas
use Illuminate\Routing\Controller as BaseController;

class AuthController extends BaseController
{
    public function showLogin() {
        if (Session::has('user_role')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'user' => 'required',
            'password' => 'required'
        ]);

        $user = strtolower(trim($request->input('user')));
        $password = $request->input('password');

        // Credenciales quemadas estricta
        if ($user === 'estudiante' && $password === '123456') {
            Session::put('user_role', 'estudiante');
            Session::put('user_name', 'Camilo');
            return redirect()->route('dashboard')->with('success', '¡Bienvenido Estudiante!');
        } 
        
        if ($user === 'profesor' && $password === '123456') {
            Session::put('user_role', 'profesor');
            Session::put('user_name', 'Prof. Martínez');
            return redirect()->route('dashboard')->with('success', '¡Bienvenido Profesor!');
        }

        return back()->withErrors(['auth_error' => '⚠️ Credenciales inválidas. Usa: estudiante/123456 o profesor/123456']);
    }

    public function logout() {
        Session::flush();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}