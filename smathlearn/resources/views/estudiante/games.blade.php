@extends('layouts.app')

@section('main-content')
<style>
  @keyframes slideInLeft { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
  @keyframes slideInRight { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
  @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
  @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
  @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
  @keyframes correctAnswer { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
  @keyframes wrongAnswer { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-10px); } 75% { transform: translateX(10px); } }

  .game-container { animation: slideInLeft 0.5s ease-out; }
  .option-btn { transition: all 0.3s; cursor: pointer; }
  .option-btn:hover { transform: translateY(-5px); }
  .option-btn.correct { animation: correctAnswer 0.6s; background: #28a745 !important; color: white !important; }
  .option-btn.incorrect { animation: wrongAnswer 0.6s; }
  
  .points-badge {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    font-weight: 800;
    font-size: 1.1rem;
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
    z-index: 1000;
    animation: pulse 1s infinite;
  }
</style>

<!-- PUNTOS EN TIEMPO REAL -->
<div class="points-badge" id="points-badge">⭐ {{ $userPoints ?? 0 }} puntos</div>

<!-- HEADER DEL JUEGO -->
<div style="background: linear-gradient(135deg, #6C4FD4 0%, #4A34A8 100%); padding: 2rem; border-radius: var(--radius-xl); color: white; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
  <div>
    <a href="{{ route('dashboard') }}" style="color: white; text-decoration: none; font-size: 1.2rem; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px; font-weight: 700; opacity: 0.9;">
      ← Volver
    </a>
    <h1 style="font-family: 'Baloo 2', cursive; font-size: 2.2rem; margin: 0;">🎮 Aprende Jugando</h1>
    <p style="margin: 5px 0 0 0; opacity: 0.9;">Elige tu juego favorito y diviértete aprendiendo</p>
  </div>
  <div style="font-size: 80px;">🚀</div>
</div>

<!-- SELECTOR DE JUEGOS -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 30px;">
  <a href="#" onclick="seleccionarJuego('quiz'); return false;" style="text-decoration: none;">
    <div class="game-selector" data-game="quiz" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF5252 100%); color: white; padding: 24px; border-radius: var(--radius-xl); text-align: center; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 24px rgba(255, 107, 107, 0.3);">
      <div style="font-size: 40px; margin-bottom: 10px;">🧠</div>
      <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.1rem; margin: 0; font-weight: 800;">Quiz Rápido</h3>
    </div>
  </a>

  <a href="#" onclick="seleccionarJuego('wordsearch'); return false;" style="text-decoration: none;">
    <div class="game-selector" data-game="wordsearch" style="background: linear-gradient(135deg, #4ECDC4 0%, #34B8A0 100%); color: white; padding: 24px; border-radius: var(--radius-xl); text-align: center; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 24px rgba(78, 205, 196, 0.3);">
      <div style="font-size: 40px; margin-bottom: 10px;">🔤</div>
      <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.1rem; margin: 0; font-weight: 800;">Sopa de Letras</h3>
    </div>
  </a>

  <a href="#" onclick="seleccionarJuego('sequences'); return false;" style="text-decoration: none;">
    <div class="game-selector" data-game="sequences" style="background: linear-gradient(135deg, #FF1493 0%, #FF69B4 100%); color: white; padding: 24px; border-radius: var(--radius-xl); text-align: center; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 24px rgba(255, 20, 147, 0.3);">
      <div style="font-size: 40px; margin-bottom: 10px;">🧠</div>
      <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.1rem; margin: 0; font-weight: 800;">Secuencias Inteligentes</h3>
    </div>
  </a>

  <a href="#" onclick="seleccionarJuego('mathchallenge'); return false;" style="text-decoration: none;">
    <div class="game-selector" data-game="mathchallenge" style="background: linear-gradient(135deg, #F4A261 0%, #E8874B 100%); color: white; padding: 24px; border-radius: var(--radius-xl); text-align: center; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 24px rgba(244, 162, 97, 0.3);">
      <div style="font-size: 40px; margin-bottom: 10px;">⚡</div>
      <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.1rem; margin: 0; font-weight: 800;">Desafío Matemático</h3>
    </div>
  </a>
</div>

<!-- ÁREA DE JUEGO -->
<div id="game-area" class="game-container" style="background: white; padding: 30px; border-radius: var(--radius-xl); box-shadow: var(--shadow-card); border: 2px solid rgba(108,79,212,0.1);">

  <!-- QUIZ -->
  <div id="quiz-game" style="display: none;">
    <div style="text-align: center; margin-bottom: 30px;">
      <h2 style="font-family: 'Baloo 2', cursive; font-size: 1.8rem; color: var(--primary); margin: 0 0 10px 0;">🧠 Quiz Rápido</h2>
      <p style="font-size: 1rem; color: var(--text-medium);">Responde correctamente y gana puntos ⭐</p>
      <div style="display: flex; justify-content: center; gap: 20px; margin-top: 15px;">
        <span style="background: #FFE66D; color: var(--text-dark); padding: 8px 16px; border-radius: 50px; font-weight: 800;">Pregunta <span id="quiz-progress">1</span>/5</span>
        <span style="background: #FF6B6B; color: white; padding: 8px 16px; border-radius: 50px; font-weight: 800;">⏱️ <span id="quiz-timer">30</span>s</span>
      </div>
    </div>

    <div id="quiz-question" style="background: #F8F7FF; padding: 25px; border-radius: var(--radius-lg); margin-bottom: 25px; border-left: 5px solid var(--primary);">
      <h3 style="font-size: 1.3rem; color: var(--text-dark); margin: 0 0 20px 0; font-weight: 800;" id="q-text">¿Cuál es el resultado de 5 × 6?</h3>
    </div>

    <div id="quiz-options" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
      <!-- Las opciones se generarán aquí -->
    </div>

    <div style="text-align: center;">
      <button onclick="siguientePregunta()" id="btn-next-quiz" style="background: var(--primary); color: white; border: none; padding: 14px 32px; border-radius: var(--radius-md); font-family: 'Baloo 2', cursive; font-size: 1rem; font-weight: 800; cursor: pointer; display: none;">Siguiente Pregunta →</button>
    </div>
  </div>

  <!-- WORD SEARCH -->
  <div id="wordsearch-game" style="display: none;">
    <div style="text-align: center; margin-bottom: 30px;">
      <h2 style="font-family: 'Baloo 2', cursive; font-size: 1.8rem; color: #4ECDC4; margin: 0 0 10px 0;">🔤 Sopa de Letras</h2>
      <p style="font-size: 1rem; color: var(--text-medium);">Encuentra todas las palabras relacionadas con matemáticas</p>
    </div>

    <div style="background: #F8F7FF; padding: 20px; border-radius: var(--radius-lg); margin-bottom: 25px; text-align: center;">
      <p style="font-weight: 700; color: var(--text-dark); margin: 0; font-size: 0.95rem;">Palabras a encontrar:</p>
      <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 12px;">
        <span style="background: white; padding: 6px 14px; border-radius: 20px; font-weight: 800; font-size: 0.85rem;">SUMA</span>
        <span style="background: white; padding: 6px 14px; border-radius: 20px; font-weight: 800; font-size: 0.85rem;">RESTA</span>
        <span style="background: white; padding: 6px 14px; border-radius: 20px; font-weight: 800; font-size: 0.85rem;">NÚMERO</span>
        <span style="background: white; padding: 6px 14px; border-radius: 20px; font-weight: 800; font-size: 0.85rem;">GEOMETRÍA</span>
        <span style="background: white; padding: 6px 14px; border-radius: 20px; font-weight: 800; font-size: 0.85rem;">ÁNGULO</span>
      </div>
    </div>

    <div style="background: white; padding: 20px; border-radius: var(--radius-lg); border: 2px solid #E6E4F0; margin-bottom: 25px; text-align: center; font-family: monospace; font-weight: 800; line-height: 2.2; letter-spacing: 2px; overflow-x: auto;">
      <div style="display: inline-block;">
        G E O M E T R Í A M<br>
        N Ú M E R O T S A<br>
        S U M A P O L U G<br>
        Á N G U L O D M U<br>
        R E S T A T I L O<br>
      </div>
    </div>

    <div style="text-align: center;">
      <button onclick="completarWordsearch()" style="background: #4ECDC4; color: white; border: none; padding: 14px 32px; border-radius: var(--radius-md); font-family: 'Baloo 2', cursive; font-size: 1rem; font-weight: 800; cursor: pointer;">
        ✓ Completé la sopa
      </button>
    </div>
  </div>

  <!-- SECUENCIAS INTELIGENTES -->
  <div id="sequences-game" style="display: none;">
    <div style="text-align: center; margin-bottom: 30px;">
      <h2 style="font-family: 'Baloo 2', cursive; font-size: 1.8rem; color: #FF1493; margin: 0 0 10px 0;">🧠 Secuencias Inteligentes</h2>
      <p style="font-size: 1rem; color: var(--text-medium);">Identifica el patrón y completa la secuencia 📊</p>
      <div style="display: flex; justify-content: center; gap: 20px; margin-top: 15px;">
        <span style="background: #FF1493; color: white; padding: 8px 16px; border-radius: 50px; font-weight: 800;">Problema <span id="seq-progress">1</span>/6</span>
        <span style="background: #FF6B6B; color: white; padding: 8px 16px; border-radius: 50px; font-weight: 800;">⏱️ <span id="seq-timer">90</span>s</span>
        <span style="background: #FFD700; color: var(--text-dark); padding: 8px 16px; border-radius: 50px; font-weight: 800;">Correctas: <span id="seq-correct">0</span>/6</span>
      </div>
    </div>

    <!-- SECUENCIA VISUAL -->
    <div style="background: linear-gradient(135deg, #FFF5F8 0%, #FFE6F0 100%); padding: 35px; border-radius: var(--radius-lg); margin-bottom: 30px; border: 3px solid #FF1493;">
      <div style="text-align: center; margin-bottom: 20px;">
        <p style="font-size: 0.95rem; color: var(--text-medium); margin: 0 0 15px 0; font-weight: 700;">Observa la secuencia y complétala:</p>
      </div>
      
      <div id="seq-numbers" style="display: flex; justify-content: center; align-items: center; gap: 15px; flex-wrap: wrap;">
        <!-- Se generará con JavaScript -->
      </div>

      <div style="text-align: center; margin-top: 20px; padding: 15px; background: #FFF0F5; border-radius: var(--radius-md); border-left: 4px solid #FF69B4;">
        <p style="font-size: 0.9rem; color: var(--text-medium); margin: 0; font-weight: 700;">💡 Pista: <span id="seq-hint" style="color: #FF1493; font-weight: 900;">Suma 2 a cada número</span></p>
      </div>
    </div>

    <!-- OPCIONES DE RESPUESTA -->
    <div style="margin-bottom: 25px;">
      <p style="font-size: 0.95rem; color: var(--text-medium); text-align: center; margin-bottom: 15px; font-weight: 700;">¿Cuál es el siguiente número?</p>
      <div id="seq-options" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px;">
        <!-- Botones de opciones -->
      </div>
    </div>

    <!-- EXPLICACIÓN EDUCATIVA -->
    <div id="seq-explanation" style="background: #E8F5E9; border: 2px solid #28a745; padding: 18px; border-radius: var(--radius-lg); margin-bottom: 25px; display: none;">
      <p style="margin: 0; color: #1e7e34; font-weight: 700; font-size: 0.95rem;">
        ✓ ¡Correcto! <span id="seq-exp-text">Sumamos 2 a cada número en la secuencia: 2 + 2 = 4, 4 + 2 = 6, 6 + 2 = 8...</span>
      </p>
    </div>

    <div style="text-align: center;">
      <button onclick="proximaSecuencia()" id="btn-next-seq" style="background: #FF1493; color: white; border: none; padding: 14px 32px; border-radius: var(--radius-md); font-family: 'Baloo 2', cursive; font-size: 1rem; font-weight: 800; cursor: pointer; display: none;">
        Siguiente Secuencia →
      </button>
    </div>
  </div>

  <!-- MATH CHALLENGE -->
  <div id="mathchallenge-game" style="display: none;">
    <div style="text-align: center; margin-bottom: 30px;">
      <h2 style="font-family: 'Baloo 2', cursive; font-size: 1.8rem; color: #F4A261; margin: 0 0 10px 0;">⚡ Desafío Matemático</h2>
      <p style="font-size: 1rem; color: var(--text-medium);">Resuelve operaciones matemáticas lo más rápido posible</p>
      <div style="display: flex; justify-content: center; gap: 20px; margin-top: 15px;">
        <span style="background: #F4A261; color: white; padding: 8px 16px; border-radius: 50px; font-weight: 800;">Problema <span id="math-progress">1</span>/5</span>
        <span style="background: #FF6B6B; color: white; padding: 8px 16px; border-radius: 50px; font-weight: 800;">⏱️ <span id="math-timer">60</span>s</span>
      </div>
    </div>

    <div id="math-problem" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFECB3 100%); padding: 40px; border-radius: var(--radius-lg); margin-bottom: 30px; text-align: center; border: 3px solid #F4A261;">
      <h3 style="font-size: 3rem; color: #E8874B; margin: 0; font-weight: 900; font-family: 'Baloo 2', cursive;" id="math-problem-text">15 + 23 = ?</h3>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
      <input type="number" id="math-answer" placeholder="Tu respuesta" style="padding: 16px; border-radius: var(--radius-md); border: 2px solid #F4A261; font-size: 1.2rem; font-weight: 800; text-align: center;" onkeypress="if(event.key === 'Enter') responderMath()">
    </div>

    <div style="text-align: center;">
      <button onclick="responderMath()" style="background: #F4A261; color: white; border: none; padding: 14px 32px; border-radius: var(--radius-md); font-family: 'Baloo 2', cursive; font-size: 1rem; font-weight: 800; cursor: pointer; width: 100%;">
        Verificar Respuesta ✓
      </button>
    </div>
  </div>

</div>

<!-- MODAL DE RESULTADO -->
<div id="result-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 2000; align-items: center; justify-content: center;">
  <div style="background: white; padding: 40px; border-radius: var(--radius-xl); text-align: center; animation: bounce 0.6s;">
    <div id="result-icon" style="font-size: 80px; margin-bottom: 20px;">🎉</div>
    <h2 id="result-title" style="font-family: 'Baloo 2', cursive; font-size: 2rem; color: var(--primary); margin: 0 0 15px 0;">¡Excelente!</h2>
    <p id="result-message" style="font-size: 1.1rem; color: var(--text-medium); margin-bottom: 20px;">+50 puntos ganados</p>
    <button onclick="cerrarModal()" style="background: var(--primary); color: white; border: none; padding: 12px 28px; border-radius: var(--radius-md); font-family: 'Baloo 2', cursive; font-size: 1rem; font-weight: 800; cursor: pointer;">
      Continuar
    </button>
  </div>
</div>

<script>
let gameActual = 'quiz';
let puntos = {{ $userPoints ?? 0 }};
let respuestasCorrectas = 0;

// Variables para Secuencias
let secuenciaActual = 0;
let secuenciasRespondidas = 0;
let respondidoSecuencia = false;

const secuencias = [
  { 
    titulo: "Suma de 2 en 2",
    numeros: [2, 4, 6, 8, 10, '?'], 
    respuesta: 12, 
    opciones: [12, 14, 11, 13], 
    pista: "Suma 2 a cada número",
    explicacion: "Sumamos 2 a cada número en la secuencia: 2 + 2 = 4, 4 + 2 = 6, 6 + 2 = 8, 8 + 2 = 10, 10 + 2 = 12",
    puntos: 15
  },
  { 
    titulo: "Multiplicación × 2",
    numeros: [1, 2, 4, 8, 16, '?'], 
    respuesta: 32, 
    opciones: [32, 24, 20, 28], 
    pista: "Multiplica por 2 cada número",
    explicacion: "Multiplicamos por 2 cada número: 1 × 2 = 2, 2 × 2 = 4, 4 × 2 = 8, 8 × 2 = 16, 16 × 2 = 32",
    puntos: 20
  },
  { 
    titulo: "Cuadrados Perfectos",
    numeros: [1, 4, 9, 16, 25, '?'], 
    respuesta: 36, 
    opciones: [36, 35, 30, 40], 
    pista: "Los cuadrados: 1², 2², 3², 4², 5²...",
    explicacion: "Estos son cuadrados perfectos: 1² = 1, 2² = 4, 3² = 9, 4² = 16, 5² = 25, 6² = 36",
    puntos: 20
  },
  { 
    titulo: "Fibonacci",
    numeros: [1, 1, 2, 3, 5, 8, '?'], 
    respuesta: 13, 
    opciones: [13, 11, 12, 14], 
    pista: "Suma los dos números anteriores",
    explicacion: "Secuencia de Fibonacci: cada número es la suma de los dos anteriores. 5 + 8 = 13",
    puntos: 25
  },
  { 
    titulo: "Resta de 3",
    numeros: [50, 47, 44, 41, 38, '?'], 
    respuesta: 35, 
    opciones: [35, 34, 36, 37], 
    pista: "Resta 3 a cada número",
    explicacion: "Restamos 3 a cada número: 50 - 3 = 47, 47 - 3 = 44, 44 - 3 = 41, 41 - 3 = 38, 38 - 3 = 35",
    puntos: 15
  },
  { 
    titulo: "Números Triangulares",
    numeros: [1, 3, 6, 10, 15, '?'], 
    respuesta: 21, 
    opciones: [21, 20, 22, 19], 
    pista: "Suma los números: 1, 1+2=3, 1+2+3=6, 1+2+3+4=10...",
    explicacion: "Números triangulares: 1, 1+2=3, 1+2+3=6, 1+2+3+4=10, 1+2+3+4+5=15, 1+2+3+4+5+6=21",
    puntos: 25
  }
];

const quizzes = [
  { pregunta: "¿Cuál es el resultado de 5 × 6?", opciones: ["20", "30", "25", "35"], respuesta: 1, puntos: 10 },
  { pregunta: "¿Cuál es 100 ÷ 4?", opciones: ["20", "30", "25", "40"], respuesta: 2, puntos: 10 },
  { pregunta: "¿Cuántos lados tiene un triángulo?", opciones: ["2", "3", "4", "5"], respuesta: 1, puntos: 10 },
  { pregunta: "¿Cuál es la fracción equivalente a 1/2?", opciones: ["2/3", "2/4", "3/5", "1/3"], respuesta: 1, puntos: 10 },
  { pregunta: "¿Cuántos minutos hay en 2 horas?", opciones: ["60", "100", "120", "90"], respuesta: 2, puntos: 10 }
];

const problemasMath = [
  { problema: "15 + 23 = ?", respuesta: 38 },
  { problema: "50 - 12 = ?", respuesta: 38 },
  { problema: "8 × 7 = ?", respuesta: 56 },
  { problema: "100 ÷ 5 = ?", respuesta: 20 },
  { problema: "6 × 9 = ?", respuesta: 54 }
];

let preguntaActualQuiz = 0;
let preguntaActualMath = 0;
let respondidoActual = false;

function seleccionarJuego(juego) {
  gameActual = juego;
  document.querySelectorAll('[id*="-game"]').forEach(el => el.style.display = 'none');
  
  if (juego === 'quiz') {
    document.getElementById('quiz-game').style.display = 'block';
    cargarPreguntaQuiz();
    iniciarTimerQuiz();
  } else if (juego === 'wordsearch') {
    document.getElementById('wordsearch-game').style.display = 'block';
  } else if (juego === 'sequences') {
    document.getElementById('sequences-game').style.display = 'block';
    cargarSecuencia();
    iniciarTimerSecuencias();
  } else if (juego === 'mathchallenge') {
    document.getElementById('mathchallenge-game').style.display = 'block';
    cargarProblemaMath();
    iniciarTimerMath();
  }
}

function cargarSecuencia() {
  const sec = secuencias[secuenciaActual];
  document.getElementById('seq-progress').innerText = secuenciaActual + 1;
  document.getElementById('seq-hint').innerText = sec.pista;
  
  // Mostrar números de la secuencia
  const numerosDiv = document.getElementById('seq-numbers');
  numerosDiv.innerHTML = '';
  
  sec.numeros.forEach((num, idx) => {
    const numEl = document.createElement('div');
    if (num === '?') {
      numEl.style = "width: 50px; height: 50px; background: #FF1493; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: 900; font-family: 'Baloo 2', cursive;";
      numEl.innerText = '?';
    } else {
      numEl.style = "width: 50px; height: 50px; background: white; color: #FF1493; border: 3px solid #FF1493; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; font-weight: 900; font-family: 'Baloo 2', cursive;";
      numEl.innerText = num;
    }
    numerosDiv.appendChild(numEl);
    
    if (idx < sec.numeros.length - 1 && num !== '?') {
      const arrow = document.createElement('div');
      arrow.innerText = '→';
      arrow.style = "font-size: 1.5rem; color: #FF1493; font-weight: 900;";
      numerosDiv.appendChild(arrow);
    }
  });
  
  // Generar opciones de respuesta (aleatorio)
  const opcionesAleatorias = [...sec.opciones].sort(() => Math.random() - 0.5);
  const optDiv = document.getElementById('seq-options');
  optDiv.innerHTML = '';
  
  opcionesAleatorias.forEach((opcion, btnIdx) => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.innerText = opcion;
    btn.style = "background: white; color: #FF1493; border: 3px solid #FF1493; padding: 16px; border-radius: var(--radius-md); font-weight: 800; font-size: 1.3rem; cursor: pointer; transition: all 0.3s; font-family: 'Baloo 2', cursive; width: 100%;";
    btn.className = 'seq-option-btn';
    btn.dataset.valor = opcion;
    
    btn.addEventListener('mouseover', function() {
      this.style.background = '#FFF5F8';
    });
    btn.addEventListener('mouseout', function() {
      this.style.background = 'white';
    });
    
    btn.addEventListener('click', function() {
      verificarSecuencia(opcion, sec);
    });
    
    optDiv.appendChild(btn);
  });
  
  document.getElementById('seq-explanation').style.display = 'none';
  document.getElementById('btn-next-seq').style.display = 'none';
  respondidoSecuencia = false;
}

function verificarSecuencia(respuesta, sec) {
  if (respondidoSecuencia) return;
  
  // Convertir a número por si acaso
  const respuestaNum = Number(respuesta);
  const correctaNum = Number(sec.respuesta);
  
  const expDiv = document.getElementById('seq-explanation');
  const esCorrecta = respuestaNum === correctaNum;
  
  if (esCorrecta) {
    // Correcto
    puntos += sec.puntos;
    secuenciasRespondidas++;
    document.getElementById('seq-correct').innerText = secuenciasRespondidas;
    actualizarPuntos();
    
    expDiv.style.background = '#E8F5E9';
    expDiv.style.borderColor = '#28a745';
    expDiv.querySelector('p').style.color = '#1e7e34';
    expDiv.querySelector('p').innerHTML = '✓ ¡Correcto! ' + sec.explicacion;
  } else {
    // Incorrecto
    expDiv.style.background = '#FFEAEA';
    expDiv.style.borderColor = '#CC0000';
    expDiv.querySelector('p').style.color = '#CC0000';
    expDiv.querySelector('p').innerHTML = '❌ Incorrecto. La respuesta correcta es: <strong>' + correctaNum + '</strong><br>' + sec.explicacion;
  }
  
  expDiv.style.display = 'block';
  respondidoSecuencia = true;
  document.getElementById('btn-next-seq').style.display = 'inline-block';
  
  // Deshabilitar botones de opciones
  document.querySelectorAll('.seq-option-btn').forEach(btn => {
    btn.disabled = true;
    btn.style.opacity = '0.6';
    btn.style.cursor = 'not-allowed';
    btn.style.pointerEvents = 'none';
  });
}

function proximaSecuencia() {
  secuenciaActual++;
  if (secuenciaActual >= secuencias.length) {
    mostrarResumenSecuencias();
  } else {
    cargarSecuencia();
  }
}

function iniciarTimerSecuencias() {
  let tiempo = 90;
  const intervalo = setInterval(() => {
    tiempo--;
    document.getElementById('seq-timer').innerText = tiempo;
    if (tiempo <= 0) {
      clearInterval(intervalo);
      mostrarResumenSecuencias();
    }
  }, 1000);
}

function mostrarResumenSecuencias() {
  const porcentaje = (secuenciasRespondidas / secuencias.length) * 100;
  mostrarResultado(true, secuenciasRespondidas * 5);
  setTimeout(() => {
    cerrarModal();
    alert(`¡Completaste el Reto de Secuencias!\n\nRespuestas correctas: ${secuenciasRespondidas}/${secuencias.length}\nPuntos ganados: ${secuenciasRespondidas * 5}\nTotal: ${puntos}\nPorcentaje: ${porcentaje.toFixed(0)}%\n\n¡Aprendiste sobre patrones matemáticos! 🎓`);
  }, 500);
}

function cargarPreguntaQuiz() {
  const quiz = quizzes[preguntaActualQuiz];
  document.getElementById('q-text').innerText = quiz.pregunta;
  document.getElementById('quiz-progress').innerText = preguntaActualQuiz + 1;
  
  const opciones = document.getElementById('quiz-options');
  opciones.innerHTML = '';
  
  quiz.opciones.forEach((opcion, idx) => {
    const btn = document.createElement('button');
    btn.className = 'option-btn';
    btn.innerText = opcion;
    btn.onclick = () => seleccionarOpcion(idx, quiz.respuesta, quiz.puntos);
    btn.style = "background: #F8F7FF; color: var(--text-dark); border: 2px solid #E6E4F0; padding: 16px; border-radius: var(--radius-md); font-weight: 800; font-size: 1rem; cursor: pointer;";
    opciones.appendChild(btn);
  });
  
  respondidoActual = false;
  document.getElementById('btn-next-quiz').style.display = 'none';
}

function seleccionarOpcion(idx, respuesta, ptos) {
  if (respondidoActual) return;
  
  const btns = document.querySelectorAll('.option-btn');
  btns[idx].classList.add(idx === respuesta ? 'correct' : 'incorrect');
  
  if (idx === respuesta) {
    puntos += ptos;
    respuestasCorrectas++;
    mostrarResultado(true, ptos);
  } else {
    mostrarResultado(false, 0);
  }
  
  respondidoActual = true;
  document.getElementById('btn-next-quiz').style.display = 'inline-block';
  btns.forEach(btn => btn.disabled = true);
}

function siguientePregunta() {
  preguntaActualQuiz++;
  if (preguntaActualQuiz >= quizzes.length) {
    mostrarResumenQuiz();
  } else {
    cargarPreguntaQuiz();
  }
}

function iniciarTimerQuiz() {
  let tiempo = 30;
  const intervalo = setInterval(() => {
    tiempo--;
    document.getElementById('quiz-timer').innerText = tiempo;
    if (tiempo <= 0) {
      clearInterval(intervalo);
      siguientePregunta();
    }
  }, 1000);
}

function cargarProblemaMath() {
  const problema = problemasMath[preguntaActualMath];
  document.getElementById('math-problem-text').innerText = problema.problema;
  document.getElementById('math-progress').innerText = preguntaActualMath + 1;
  document.getElementById('math-answer').value = '';
  document.getElementById('math-answer').focus();
}

function responderMath() {
  const respuesta = parseInt(document.getElementById('math-answer').value);
  const problema = problemasMath[preguntaActualMath];
  
  if (respuesta === problema.respuesta) {
    puntos += 20;
    respuestasCorrectas++;
    mostrarResultado(true, 20);
  } else {
    mostrarResultado(false, 0);
  }
  
  preguntaActualMath++;
  if (preguntaActualMath >= problemasMath.length) {
    setTimeout(mostrarResumenMath, 1500);
  } else {
    setTimeout(cargarProblemaMath, 1500);
  }
}

function iniciarTimerMath() {
  let tiempo = 60;
  const intervalo = setInterval(() => {
    tiempo--;
    document.getElementById('math-timer').innerText = tiempo;
    if (tiempo <= 0) {
      clearInterval(intervalo);
      mostrarResumenMath();
    }
  }, 1000);
}

function mostrarResultado(correcto, puntoGanado) {
  const modal = document.getElementById('result-modal');
  const icon = document.getElementById('result-icon');
  const title = document.getElementById('result-title');
  const message = document.getElementById('result-message');
  
  if (correcto) {
    icon.innerText = '🎉';
    title.innerText = '¡Excelente!';
    message.innerText = `+${puntoGanado} puntos`;
  } else {
    icon.innerText = '❌';
    title.innerText = 'Intenta de nuevo';
    message.innerText = 'Respuesta incorrecta';
  }
  
  modal.style.display = 'flex';
  actualizarPuntos();
}

function actualizarPuntos() {
  document.getElementById('points-badge').innerText = `⭐ ${puntos} puntos`;
}

function cerrarModal() {
  document.getElementById('result-modal').style.display = 'none';
}

function completarWordsearch() {
  respuestasCorrectas = 5;
  puntos += 50;
  mostrarResultado(true, 50);
  setTimeout(() => {
    cerrarModal();
    alert('¡Felicidades! Has completado la sopa de letras. +50 puntos');
  }, 500);
}

function mostrarResumenQuiz() {
  const porcentaje = (respuestasCorrectas / quizzes.length) * 100;
  alert(`Completaste el Quiz!\n\nRespuestas correctas: ${respuestasCorrectas}/${quizzes.length}\nPuntos totales: ${puntos}\nPorcentaje: ${porcentaje.toFixed(0)}%`);
}

function mostrarResumenMath() {
  alert(`¡Desafío matemático completado!\n\nProblemas correctos: ${respuestasCorrectas}/${problemasMath.length}\nPuntos totales: ${puntos}`);
}

// Iniciar con quiz
window.addEventListener('load', () => {
  seleccionarJuego('quiz');
});
</script>
@endsection
