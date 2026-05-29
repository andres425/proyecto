<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;

class DashboardController extends BaseController
{
    public function index() {
        if (!Session::has('user_role')) {
            return redirect()->route('login');
        }
        
        $role = Session::get('user_role');
        $alumnoActual = Session::get('user_name', 'Camilo T.');

        // 1. OBTENER SOLO EJERCICIOS NO RESPONDIDOS POR ESTE ALUMNO
        // Hacemos un LEFT JOIN con la tabla respuestas filtrando por el alumno actual.
        // Si el resultado de la unión es NULL, significa que el alumno no lo ha respondido.
        $anuncios = DB::table('ejercicios')
            ->leftJoin('respuestas', function($join) use ($alumnoActual) {
                $join->on('ejercicios.id', '=', 'respuestas.ejercicio_id')
                     ->where('respuestas.alumno', '=', $alumnoActual);
            })
            ->whereNull('respuestas.id') // Filtrar: Solo los que NO tienen respuesta
            ->select('ejercicios.*')
            ->orderBy('ejercicios.id', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'materia' => $item->materia,
                    'contenido' => $item->contenido,
                    'fecha' => date('d/m/Y h:i A', strtotime($item->created_at)),
                    'autor' => $item->autor
                ];
            })->toArray();

        // 2. Leer TODAS las respuestas para la vista del Profesor
        $respuestas = DB::table('respuestas')->orderBy('id', 'desc')->get()->map(function($item) {
            return [
                'alumno' => $item->alumno,
                'materia' => $item->materia,
                'pregunta' => $item->pregunta,
                'solucion' => $item->solucion,
                'fecha' => date('d/m/Y h:i A', strtotime($item->created_at))
            ];
        })->toArray();

        if ($role === 'profesor') {
            return view('profesor.inicio', compact('anuncios', 'respuestas'));
        }

        return view('estudiante.inicio', compact('anuncios'));
    }

    public function iaModule() {
        if (!Session::has('user_role') || Session::get('user_role') !== 'estudiante') {
            return redirect()->route('dashboard');
        }
        return view('estudiante.ia');
    }

public function preguntarIA(Request $request) {
    if (!Session::has('user_role')) {
        return response()->json(['error' => 'No autorizado'], 403);
    }

    $prompt = $request->input('prompt');
    if (empty($prompt)) {
        return response()->json(['respuesta' => '¡Escribe una pregunta para poder ayudarte! 🤖']);
    }

    $apiKey = env('GROQ_API_KEY');
    if (!$apiKey) {
        return response()->json(['respuesta' => '🤖 Error: Falta GROQ_API_KEY en .env']);
    }

    try {
        $systemInstruction = "Eres SmartBuddy, un tutor escolar amigable. Responde con emojis y estructura clara.";

        $url = "https://api.groq.com/openai/v1/chat/completions";

        $payload = [
            'model' => 'llama-3.1-8b-instant',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemInstruction
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 1024,
            'temperature' => 0.7
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json'
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return response()->json(['respuesta' => '🤖 Error de conexión: ' . $error]);
        }

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            $textoIA = $data['choices'][0]['message']['content'] ?? 'No obtuve respuesta.';
            return response()->json(['respuesta' => $textoIA]);
        }

        return response()->json(['respuesta' => '🤖 Error de Groq (HTTP ' . $httpCode . '): ' . $response]);

    } catch (\Exception $e) {
        return response()->json(['respuesta' => '🤖 Error de conexión: ' . $e->getMessage()]);
    }
}
    public function responderEjercicio(Request $request) {
        if (!Session::has('user_role') || Session::get('user_role') !== 'estudiante') {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'ejercicio_id' => 'required',
            'materia' => 'required',
            'pregunta_contenido' => 'required',
            'respuesta_texto' => 'required'
        ]);

        // Insertar en la base de datos con el nombre exacto de la sesión
        DB::table('respuestas')->insert([
            'ejercicio_id' => $request->input('ejercicio_id'),
            'materia' => $request->input('materia'),
            'pregunta' => $request->input('pregunta_contenido'),
            'alumno' => Session::get('user_name', 'Camilo T.'),
            'solucion' => $request->input('respuesta_texto'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('dashboard')->with('success', '🚀 ¡Tu solución ha sido enviada al profesor con éxito!');
    }

    public function games() {
        if (!Session::has('user_role') || Session::get('user_role') !== 'estudiante') {
            return redirect()->route('dashboard');
        }
        
        // Obtener puntos del usuario desde la sesión o BD (simulado por ahora)
        $userPoints = Session::get('user_points', 0);
        
        return view('estudiante.games', compact('userPoints'));
    }
}