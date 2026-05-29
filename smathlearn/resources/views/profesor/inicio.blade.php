@extends('layouts.app')

@section('main-content')
<style>
  .chat-message {
    animation: fadeInUp 0.4s ease-out;
  }
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  #btn-enviar-ia:hover {
    background: linear-gradient(135deg, var(--primary) 0%, #3a2485 100%);
    box-shadow: 0 6px 16px rgba(74, 52, 168, 0.3);
    transform: translateY(-2px);
  }
</style>

<div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 25px; width: 100%;">
    
    <!-- COLUMNA 1: PUBLICAR MISIÓN -->
    <div style="background: white; padding: 25px; border-radius: var(--radius-xl); box-shadow: var(--shadow-card); border: 2px solid rgba(108,79,212,0.1); height: fit-content;">
        <h2 style="font-family: 'Baloo 2', cursive; color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
          📝 Publicar Nueva Misión
        </h2>
        
        <form action="{{ route('profesor.publicar') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 800; margin-bottom: 8px; color: var(--text-dark);">📚 Asignatura:</label>
                <select name="materia" style="width: 100%; padding: 12px; border-radius: var(--radius-md); border: 2px solid #E6E4F0; font-family: 'Nunito', sans-serif; font-weight: 700; color: var(--text-dark); background: white;">
                    <option value="🔢 Matemáticas">🔢 Matemáticas</option>
                    <option value="🧬 Ciencias Naturales">🧬 Ciencias Naturales</option>
                    <option value="🌍 Ciencias Sociales">🌍 Ciencias Sociales</option>
                    <option value="✍️ Lenguaje e Idiomas">✍️ Lenguaje e Idiomas</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 800; margin-bottom: 8px; color: var(--text-dark);">✍️ Pregunta o Problema:</label>
                <textarea name="ejercicio" rows="4" placeholder="Ej: Resuelve el siguiente problema..." style="width: 100%; padding: 15px; border-radius: var(--radius-md); border: 2px solid #E6E4F0; font-family: 'Nunito', sans-serif; font-weight: 600; color: var(--text-dark); resize: none;" required></textarea>
            </div>

            <button type="submit" style="background: var(--primary); color: white; border: none; font-weight: 800; width: 100%; padding: 14px; border-radius: var(--radius-md); cursor: pointer; font-family: 'Baloo 2', cursive; font-size: 1.1rem; box-shadow: 0 4px 0 #4A34A8; transition: all 0.2s;">
                Lanzar Ejercicio 🚀
            </button>
        </form>
    </div>

    <!-- COLUMNA 2: RESPUESTAS DE ALUMNOS -->
    <div style="background: white; padding: 25px; border-radius: var(--radius-xl); box-shadow: var(--shadow-card); border: 2px solid rgba(40,167,69,0.15);">
        <h2 style="font-family: 'Baloo 2', cursive; color: #28a745; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
          📥 Soluciones Entregadas
        </h2>

        <div style="flex: 1; overflow-y: auto; max-height: 600px; padding-right: 5px;">
            @if(empty($respuestas) || count($respuestas) === 0)
                <div style="text-align: center; padding: 40px 20px; color: var(--text-light);">
                    <div style="font-size: 40px; margin-bottom: 10px;">📭</div>
                    <p style="font-weight: 700; margin-bottom: 0;">Ningún estudiante ha enviado respuestas todavía.</p>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    @foreach($respuestas as $resp)
                        <div style="background: #F4FBF7; border: 2px solid rgba(40,167,69,0.2); padding: 16px; border-radius: var(--radius-lg);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-weight: 800; color: #1e7e34; font-size: 0.95rem;">👤 {{ $resp['alumno'] }}</span>
                                <small style="color: var(--text-light); font-weight: 700;">{{ $resp['fecha'] }}</small>
                            </div>
                            
                            <div style="font-size: 0.85rem; color: var(--text-medium); margin-bottom: 8px; background: white; padding: 6px 10px; border-radius: 6px; border: 1px solid #E6E4F0;">
                                <strong>Q:</strong> {{ $resp['pregunta'] }}
                            </div>

                            <p style="font-size: 0.95rem; color: var(--text-dark); font-weight: 700; margin-bottom: 0; background: #E8F5E9; padding: 10px; border-radius: var(--radius-md); border-left: 4px solid #28a745;">
                                <strong>R:</strong> {{ $resp['solucion'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- COLUMNA 3: SMARTBUDDY PARA PROFESOR -->
    <div style="background: white; padding: 25px; border-radius: var(--radius-xl); box-shadow: var(--shadow-card); border: 2px solid rgba(108,79,212,0.1); display: flex; flex-direction: column; height: fit-content;">
        <h2 style="font-family: 'Baloo 2', cursive; color: var(--primary); margin-bottom: 18px; display: flex; align-items: center; gap: 10px;">
          🤖 SmartBuddy Profesor
        </h2>
        <p style="font-size: 0.85rem; color: var(--text-medium); margin-bottom: 18px; font-weight: 700;">Genera explicaciones, crea ejercicios o revisa respuestas con IA</p>
        
        <div id="chat-box-profesor" style="flex: 1; min-height: 280px; max-height: 380px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; padding: 18px; background: linear-gradient(180deg, #F8F7FF 0%, #FAFBFF 100%); border-radius: var(--radius-lg); border: 2px solid rgba(108,79,212,0.08); margin-bottom: 15px; width: 100%; scroll-behavior: smooth;">
            
            <div class="chat-message" style="align-self: flex-start; background: white; color: var(--text-dark); padding: 12px 16px; border-radius: 12px 14px 14px 4px; max-width: 95%; font-weight: 700; box-shadow: 0 4px 12px rgba(0,0,0,0.05); font-size: 0.9rem; border-left: 4px solid var(--primary); line-height: 1.5;">
              Hola Profesor 👋<br>¿Necesitas ayuda con <strong>explicaciones</strong>, <strong>ejercicios</strong> o <strong>evaluaciones</strong>?
            </div>

        </div>

        <div style="display: flex; gap: 10px; background: rgba(108,79,212,0.03); padding: 12px 16px; border-radius: 50px; align-items: center; border: 2px solid rgba(108,79,212,0.12);">
            <input type="text" id="user-prompt-profesor" placeholder="Tu pregunta..." 
                   style="flex: 1; border: none; background: transparent; padding: 8px; font-family: 'Nunito', sans-serif; font-size: 0.9rem; font-weight: 700; color: var(--text-dark); outline: none;"
                   onkeypress="if(event.key === 'Enter') enviarPreguntaProfesor()">
            
            <button onclick="enviarPreguntaProfesor()" id="btn-enviar-ia-profesor" style="background: var(--primary); color: white; border: none; font-weight: 800; padding: 10px 24px; border-radius: 50px; cursor: pointer; font-family: 'Baloo 2', cursive; font-size: 0.95rem; display: flex; align-items: center; gap: 6px; transition: all 0.2s; white-space: nowrap; box-shadow: 0 4px 12px rgba(74, 52, 168, 0.2);">
              Enviar ⚡
            </button>
        </div>
    </div>

</div>

<script>
function enviarPreguntaProfesor() {
    const input = document.getElementById('user-prompt-profesor');
    const chatBox = document.getElementById('chat-box-profesor');
    const btn = document.getElementById('btn-enviar-ia-profesor');
    const texto = input.value.trim();

    if (texto === "") return;

    // Mostrar mensaje del profesor
    const miMensaje = document.createElement('div');
    miMensaje.className = 'chat-message';
    miMensaje.style = "align-self: flex-end; background: linear-gradient(135deg, var(--primary) 0%, #3a2485 100%); color: white; padding: 10px 14px; border-radius: 14px 4px 14px 14px; max-width: 85%; font-weight: 700; font-size: 0.9rem; margin-bottom: 8px; box-shadow: 0 4px 12px rgba(74, 52, 168, 0.3); word-wrap: break-word;";
    miMensaje.innerText = texto;
    chatBox.appendChild(miMensaje);

    input.value = "";
    input.disabled = true;
    btn.disabled = true;
    btn.innerHTML = "Pensando... 🧠";
    btn.style.opacity = "0.7";

    // Burbuja de carga
    const burbujaCarga = document.createElement('div');
    burbujaCarga.className = 'chat-message';
    burbujaCarga.style = "align-self: flex-start; background: linear-gradient(135deg, #E6E4F0 0%, #F0EDFF 100%); color: var(--text-medium); padding: 10px 14px; border-radius: 12px 14px 14px 4px; max-width: 80%; font-weight: 700; font-style: italic; font-size: 0.85rem; margin-bottom: 8px;";
    burbujaCarga.innerHTML = '⏳ Analizando...';
    chatBox.appendChild(burbujaCarga);
    chatBox.scrollTop = chatBox.scrollHeight;

    // Hacer petición
    fetch("{{ route('ia.preguntar') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ prompt: texto })
    })
    .then(response => {
        if (!response.ok) throw new Error("Error en el servidor");
        return response.json();
    })
    .then(data => {
        burbujaCarga.remove();

        let textoFinal = data.respuesta || "No pude procesar una respuesta.";

        // Formatear el texto
        textoFinal = textoFinal.replace(/\n/g, '<br>');
        textoFinal = textoFinal.replace(/\*\*(.*?)\*\*/g, '<strong style="color: var(--primary); font-weight: 900;">$1</strong>');
        textoFinal = textoFinal.replace(/\*(.*?)\*/g, '<em style="color: var(--accent-blue); font-style: italic;">$1</em>');
        textoFinal = textoFinal.replace(/```html|```/g, '');
        textoFinal = textoFinal.replace(/- /g, '<br>✓ ');

        const respuestaRobot = document.createElement('div');
        respuestaRobot.className = 'chat-message';
        respuestaRobot.style = "align-self: flex-start; background: linear-gradient(135deg, #FFFFFF 0%, #F8F7FF 100%); color: var(--text-dark); padding: 12px 16px; border-radius: 12px 14px 14px 4px; max-width: 95%; box-shadow: 0 4px 12px rgba(0,0,0,0.05); font-size: 0.9rem; border-left: 4px solid #28a745; line-height: 1.6; margin-bottom: 8px; word-wrap: break-word;";
        
        respuestaRobot.innerHTML = textoFinal;
        chatBox.appendChild(respuestaRobot);
    })
    .catch(error => {
        burbujaCarga.remove();
        const errorBurbuja = document.createElement('div');
        errorBurbuja.className = 'chat-message';
        errorBurbuja.style = "align-self: flex-start; background: #FFEAEA; color: #CC0000; padding: 10px 14px; border-radius: 12px 14px 14px 4px; max-width: 80%; font-weight: 700; border-left: 4px solid #CC0000;";
        errorBurbuja.innerText = "❌ Error al conectar.";
        chatBox.appendChild(errorBurbuja);
        console.error(error);
    })
    .finally(() => {
        input.disabled = false;
        btn.disabled = false;
        btn.innerHTML = "Enviar ⚡";
        btn.style.opacity = "1";
        chatBox.scrollTop = chatBox.scrollHeight;
        input.focus();
    });
}

// Agregar animación CSS de spin
const style = document.createElement('style');
style.textContent = `
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
`;
document.head.appendChild(style);
</script>
@endsection