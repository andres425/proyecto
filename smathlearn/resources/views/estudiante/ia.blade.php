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
  #user-prompt:focus {
    background: rgba(108, 79, 212, 0.05);
    border-radius: 8px;
  }
</style>

<div class="welcome-banner" style="background: linear-gradient(135deg, #4A34A8 0%, var(--primary) 100%); min-height: 160px; padding: 2rem; margin-bottom: 25px; width: 100%; border-radius: var(--radius-xl); position: relative; overflow: hidden;">
  <div style="position: absolute; right: -20px; top: -20px; font-size: 120px; opacity: 0.1;">🤖</div>
  <div class="welcome-text" style="padding-bottom: 0; position: relative; z-index: 1;">
    <h1 style="font-family: 'Baloo 2', cursive; font-size: 2rem; display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
      🤖 SmartBuddy — Tu Tutor IA Personal
    </h1>
    <p style="font-size: 1rem; opacity: 0.95; margin: 0;">¡Pregúntame lo que quieras de matemáticas, ciencias o ayuda para resolver los problemas de tu profesor! Estoy aquí 24/7 para ti. 📚✨</p>
  </div>
</div>

<div style="background: white; border-radius: var(--radius-xl); box-shadow: 0 10px 40px rgba(0,0,0,0.08); padding: 25px; min-height: 550px; width: 100%; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid rgba(108,79,212,0.1);">
  
  <div id="chat-box" style="flex: 1; min-height: 420px; max-height: 500px; overflow-y: auto; display: flex; flex-direction: column; gap: 16px; padding: 25px; background: linear-gradient(180deg, #F8F7FF 0%, #FAFBFF 100%); border-radius: var(--radius-lg); border: 2px solid rgba(108,79,212,0.08); margin-bottom: 20px; width: 100%; scroll-behavior: smooth;">
    
    <div class="chat-message" style="align-self: flex-start; background: white; color: var(--text-dark); padding: 16px 22px; border-radius: 18px 20px 20px 6px; max-width: 85%; font-weight: 700; box-shadow: 0 6px 16px rgba(0,0,0,0.06); font-size: 0.98rem; border-left: 5px solid var(--primary); line-height: 1.6;">
      ¡Hola 👋! Soy SmartBuddy, tu tutor inteligente. 🚀<br><br>Puedo ayudarte con:<br>✅ Explicaciones de cualquier tema<br>✅ Resolución de problemas paso a paso<br>✅ Revisión de tus respuestas<br><br>¿Cuál es tu pregunta? 🤔
    </div>

  </div>

  <div style="display: flex; gap: 12px; background: linear-gradient(135deg, rgba(108,79,212,0.03) 0%, rgba(108,79,212,0.01) 100%); padding: 14px 20px; border-radius: 60px; align-items: center; border: 2px solid rgba(108,79,212,0.15); width: 100%; backdrop-filter: blur(10px);">
    <span style="font-size: 1.3rem;">💬</span>
    <input type="text" id="user-prompt" placeholder="Escribe aquí tu pregunta... (Ej: ¿Cómo se resuelve una ecuación cuadrática?)" 
           style="flex: 1; border: none; background: transparent; padding: 12px 8px; font-family: 'Nunito', sans-serif; font-size: 0.98rem; font-weight: 700; color: var(--text-dark); outline: none; transition: background 0.3s ease;"
           onkeypress="if(event.key === 'Enter') enviarPregunta()">
    
    <button onclick="enviarPregunta()" id="btn-enviar-ia" style="background: linear-gradient(135deg, var(--primary) 0%, #3a2485 100%); color: white; border: none; font-weight: 800; padding: 12px 32px; border-radius: 50px; cursor: pointer; font-family: 'Baloo 2', cursive; font-size: 1rem; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; white-space: nowrap; box-shadow: 0 4px 12px rgba(74, 52, 168, 0.2);">
      Enviar ⚡
    </button>
  </div>
</div>

<script>
function enviarPregunta() {
    const input = document.getElementById('user-prompt');
    const chatBox = document.getElementById('chat-box');
    const btn = document.getElementById('btn-enviar-ia');
    const texto = input.value.trim();

    if (texto === "") return;

    // 1. Mostrar tu mensaje en el chat (lado derecho)
    const miMensaje = document.createElement('div');
    miMensaje.className = 'chat-message';
    miMensaje.style = "align-self: flex-end; background: linear-gradient(135deg, var(--primary) 0%, #3a2485 100%); color: white; padding: 14px 20px; border-radius: 20px 6px 20px 20px; max-width: 80%; font-weight: 700; font-size: 0.98rem; margin-bottom: 10px; box-shadow: 0 6px 16px rgba(74, 52, 168, 0.3); word-wrap: break-word;";
    miMensaje.innerText = texto;
    chatBox.appendChild(miMensaje);

    input.value = "";
    input.disabled = true;
    btn.disabled = true;
    btn.innerHTML = "Pensando... 🧠";
    btn.style.opacity = "0.7";

    // 2. Crear la burbuja de carga temporal mientras Gemini responde
    const burbujaCarga = document.createElement('div');
    burbujaCarga.className = 'chat-message';
    burbujaCarga.style = "align-self: flex-start; background: linear-gradient(135deg, #E6E4F0 0%, #F0EDFF 100%); color: var(--text-medium); padding: 14px 20px; border-radius: 18px 20px 20px 6px; max-width: 80%; font-weight: 700; font-style: italic; font-size: 0.95rem; margin-bottom: 10px; display: flex; align-items: center; gap: 10px;";
    burbujaCarga.innerHTML = '<span style="font-size: 1.2rem; display: inline-block; animation: spin 1s linear infinite;">⏳</span> Analizando tu pregunta...';
    chatBox.appendChild(burbujaCarga);
    chatBox.scrollTop = chatBox.scrollHeight;

    // 3. Hacer la petición al controlador de Laravel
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
        burbujaCarga.remove(); // Quitamos el mensaje de carga

        let textoFinal = data.respuesta || "🤖 No pude procesar una respuesta. Inténtalo de nuevo.";

        // ORDENAR EL TEXTO: Cambiamos el formato Markdown de Gemini a HTML limpio
        textoFinal = textoFinal.replace(/\n/g, '<br>'); // Saltos de línea legibles
        textoFinal = textoFinal.replace(/\*\*(.*?)\*\*/g, '<strong style="color: var(--primary); font-weight: 900;">$1</strong>'); // Negritas con color
        textoFinal = textoFinal.replace(/\*(.*?)\*/g, '<em style="color: var(--accent-blue); font-style: italic;">$1</em>'); // Cursivas
        textoFinal = textoFinal.replace(/```html|```/g, ''); // Limpiar residuos de código
        textoFinal = textoFinal.replace(/- /g, '<br>✓ '); // Convertir listas a viñetas

        // 4. Mostrar la respuesta organizada del Robot en el chat (lado izquierdo)
        const respuestaRobot = document.createElement('div');
        respuestaRobot.className = 'chat-message';
        respuestaRobot.style = "align-self: flex-start; background: linear-gradient(135deg, #FFFFFF 0%, #F8F7FF 100%); color: var(--text-dark); padding: 18px 22px; border-radius: 18px 20px 20px 6px; max-width: 90%; box-shadow: 0 6px 16px rgba(0,0,0,0.06); font-size: 0.98rem; border-left: 5px solid #28a745; line-height: 1.8; margin-bottom: 10px; word-wrap: break-word;";
        
        // Usamos innerHTML para que el navegador interprete las etiquetas
        respuestaRobot.innerHTML = textoFinal;
        
        chatBox.appendChild(respuestaRobot);
    })
    .catch(error => {
        burbujaCarga.remove();
        const errorBurbuja = document.createElement('div');
        errorBurbuja.className = 'chat-message';
        errorBurbuja.style = "align-self: flex-start; background: linear-gradient(135deg, #FFEAEA 0%, #FFE6E6 100%); color: #CC0000; padding: 14px 20px; border-radius: 18px 20px 20px 6px; max-width: 80%; font-weight: 700; border-left: 5px solid #CC0000;";
        errorBurbuja.innerText = "❌ Hubo un problema al conectar. Intenta de nuevo.";
        chatBox.appendChild(errorBurbuja);
        console.error(error);
    })
    .finally(() => {
        // Reactivar los campos para poder seguir preguntando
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