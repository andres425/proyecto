<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;

class ProfessorController extends BaseController
{
    public function publicar(Request $request)
    {
        $request->validate([
            'materia' => 'required|string',
            'ejercicio' => 'required|string'
        ]);

        // Guardar físicamente en la base de datos
        DB::table('ejercicios')->insert([
            'materia' => $request->input('materia'),
            'contenido' => $request->input('ejercicio'),
            'autor' => Session::get('user_name', 'Profesor'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('dashboard')->with('success', '🚀 ¡Misión lanzada a la pizarra con éxito!');
    }
}