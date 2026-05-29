@extends('layouts.app')

@section('main-content')
<style>
  @keyframes slideIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
  }
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
  }
  
  .card-mission {
    animation: slideIn 0.5s ease-out;
  }
  
  .btn-play:hover {
    transform: scale(1.08);
    box-shadow: 0 12px 32px rgba(74, 52, 168, 0.4) !important;
  }
  
  .streak-badge {
    animation: pulse 2s infinite;
  }
  
  .floating-icon {
    animation: float 3s ease-in-out infinite;
  }

  .progress-ring {
    transform: rotate(-90deg);
    transform-origin: 50% 50%;
  }

  .progress-ring__circle {
    transition: stroke-dashoffset 0.5s ease;
    fill: transparent;
    stroke: var(--primary);
    stroke-width: 4;
  }

  .stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.1) !important;
  }
</style>

<!-- HEADER ANIMADO -->
<div class="welcome-banner" style="background: linear-gradient(135deg, #6C4FD4 0%, #4A34A8 100%); padding: 2.5rem; border-radius: var(--radius-xl); color: white; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden;">
  <div style="position: absolute; right: -40px; top: -40px; font-size: 200px; opacity: 0.1;">🎮</div>
  <div style="position: relative; z-index: 1;">
    <p style="font-size: 1.15rem; margin-bottom: 8px; opacity: 0.95;">¡Hola de nuevo! 👋</p>
    <h1 style="font-family: 'Baloo 2', cursive; font-size: 2.4rem; line-height: 1.1; margin-bottom: 15px;">¡Listo para aprender,<br><span style="color: var(--accent-yellow); text-shadow: 0 4px 12px rgba(0,0,0,0.2);">{{ Session::get('user_name', 'Camilo') }}</span>? 🎮</h1>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
      <div class="streak-badge" style="background: rgba(255,255,255,0.25); padding: 8px 18px; border-radius: 50px; font-weight: 800; font-size: 0.9rem; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 8px;">
        🔥 {{ rand(3, 15) }} días de racha
      </div>
      <div style="background: rgba(255,255,255,0.15); padding: 8px 18px; border-radius: 50px; font-weight: 800; font-size: 0.9rem; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 8px;">
        ⭐ Nivel {{ rand(5, 12) }}
      </div>
    </div>
  </div>
  <div class="floating-icon" style="font-size: 120px; opacity: 0.8;">🦸‍♂️</div>
</div>

<!-- ACCESO RÁPIDO A JUEGOS -->
<div style="margin-bottom: 30px;">
  <h2 style="font-family: 'Baloo 2', cursive; color: var(--text-dark); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 1.6rem;">
    🎮 Aprende Jugando
  </h2>
  
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px;">
    <!-- JUEGO 1: QUIZ -->
    <a href="{{ route('games.quiz') }}" style="text-decoration: none;">
      <div class="btn-play" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF5252 100%); color: white; padding: 28px 20px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(255, 107, 107, 0.3); text-align: center; transition: all 0.3s; cursor: pointer; border: none; width: 100%;">
        <div style="font-size: 50px; margin-bottom: 12px;">🧠</div>
        <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.2rem; margin: 0 0 8px 0; font-weight: 800;">Quiz Rápido</h3>
        <p style="font-size: 0.85rem; margin: 0; opacity: 0.9;">Responde preguntas y gana puntos</p>
      </div>
    </a>

    <!-- JUEGO 2: SOPA DE LETRAS -->
    <a href="{{ route('games.wordSearch') }}" style="text-decoration: none;">
      <div class="btn-play" style="background: linear-gradient(135deg, #4ECDC4 0%, #34B8A0 100%); color: white; padding: 28px 20px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(78, 205, 196, 0.3); text-align: center; transition: all 0.3s; cursor: pointer; border: none; width: 100%;">
        <div style="font-size: 50px; margin-bottom: 12px;">🔤</div>
        <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.2rem; margin: 0 0 8px 0; font-weight: 800;">Sopa de Letras</h3>
        <p style="font-size: 0.85rem; margin: 0; opacity: 0.9;">Encuentra conceptos matemáticos</p>
      </div>
    </a>

    <!-- JUEGO 3: MATCHING -->
    <a href="{{ route('games.matching') }}" style="text-decoration: none;">
      <div class="btn-play" style="background: linear-gradient(135deg, #95E1D3 0%, #6BC47B 100%); color: white; padding: 28px 20px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(107, 196, 123, 0.3); text-align: center; transition: all 0.3s; cursor: pointer; border: none; width: 100%;">
        <div style="font-size: 50px; margin-bottom: 12px;">🧩</div>
        <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.2rem; margin: 0 0 8px 0; font-weight: 800;">Emparejar</h3>
        <p style="font-size: 0.85rem; margin: 0; opacity: 0.9;">Conecta conceptos relacionados</p>
      </div>
    </a>

    <!-- JUEGO 4: DESAFÍO MATEMÁTICO -->
    <a href="{{ route('games.mathChallenge') }}" style="text-decoration: none;">
      <div class="btn-play" style="background: linear-gradient(135deg, #F4A261 0%, #E8874B 100%); color: white; padding: 28px 20px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(244, 162, 97, 0.3); text-align: center; transition: all 0.3s; cursor: pointer; border: none; width: 100%;">
        <div style="font-size: 50px; margin-bottom: 12px;">⚡</div>
        <h3 style="font-family: 'Baloo 2', cursive; font-size: 1.2rem; margin: 0 0 8px 0; font-weight: 800;">Desafío Matemático</h3>
        <p style="font-size: 0.85rem; margin: 0; opacity: 0.9;">Resuelve problemas en tiempo récord</p>
      </div>
    </a>
  </div>
</div>

<!-- MISIONES DE LA PIZARRA -->
<div style="margin-bottom: 25px;">
  <h2 style="font-family: 'Baloo 2', cursive; color: var(--text-dark); margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
    🎯 Misiones de la Pizarra (Tareas de tu Profesor)
  </h2>

  @if(empty($anuncios) || count($anuncios) === 0)
    <div style="background: white; padding: 40px; border-radius: var(--radius-xl); text-align: center; box-shadow: var(--shadow-card); border: 3px dashed rgba(108,79,212,0.15);">
      <div style="font-size: 50px; margin-bottom: 15px; animation: float 3s ease-in-out infinite;">✨</div>
      <p style="font-weight: 700; color: var(--text-medium); font-size: 1.1rem; margin: 0;">¡Al día! Tu profesor no ha publicado ejercicios hoy.</p>
      <p style="font-size: 0.95rem; color: var(--text-light); margin-top: 8px;">Aprovecha para jugar y aprender con SmartBuddy 🤖</p>
    </div>
  @else
    <div style="display: flex; flex-direction: column; gap: 16px;">
      @foreach($anuncios as $item)
        <div class="card-mission" style="background: white; border: 2px solid rgba(108,79,212,0.12); box-shadow: var(--shadow-card); padding: 24px; border-radius: var(--radius-xl); transition: all 0.3s;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <span style="background: var(--primary); color: white; padding: 8px 18px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
              📚 {{ $item['materia'] }}
            </span>
            <small style="color: var(--text-light); font-weight: 700;">🕒 {{ $item['fecha'] }}</small>
          </div>
          
          <p style="font-size: 1.15rem; margin-bottom: 20px; color: var(--text-dark); font-weight: 700; line-height: 1.5; background: #F8F7FF; padding: 16px; border-radius: var(--radius-lg); border-left: 5px solid var(--primary);">
            {{ $item['contenido'] }}
          </p>
          
          <form action="{{ route('estudiante.responder') }}" method="POST" style="background: linear-gradient(135deg, #F1EFFD 0%, #F5F3FE 100%); padding: 18px; border-radius: var(--radius-lg);">
            @csrf
            <input type="hidden" name="ejercicio_id" value="{{ $item['id'] }}">
            <input type="hidden" name="materia" value="{{ $item['materia'] }}">
            <input type="hidden" name="pregunta_contenido" value="{{ $item['contenido'] }}">
            
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
              <input type="text" name="respuesta_texto" placeholder="Escribe tu solución o respuesta aquí..." 
                     style="flex: 1; min-width: 280px; padding: 14px 18px; border-radius: var(--radius-md); border: 2px solid rgba(108,79,212,0.15); font-family: 'Nunito', sans-serif; font-weight: 700; color: var(--text-dark); outline: none; background: white; transition: all 0.2s;" required autocomplete="off">
              <button type="submit" style="background: var(--accent-green); color: var(--text-dark); border: none; font-weight: 800; padding: 0 28px; height: 48px; border-radius: var(--radius-md); cursor: pointer; font-family: 'Baloo 2', cursive; font-size: 1rem; transition: all 0.2s; box-shadow: 0 4px 0 #b8df14; white-space: nowrap;">
                Enviar Solución 🚀
              </button>
            </div>
          </form>
        </div>
      @endforeach
    </div>
  @endif
</div>

<!-- ESTADÍSTICAS MEJORADAS -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
  <div class="stat-card" style="background: linear-gradient(135deg, #FFE66D 0%, #FFD93D 100%); padding: 28px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(255, 217, 61, 0.3); transition: all 0.3s; cursor: pointer;">
    <div style="font-size: 36px; margin-bottom: 12px;">📚</div>
    <p style="font-size: 0.9rem; color: rgba(0,0,0,0.7); margin-bottom: 8px; font-weight: 700;">Lecciones Completadas</p>
    <div style="font-size: 2.4rem; font-family: 'Baloo 2', cursive; color: var(--text-dark); margin-bottom: 8px; font-weight: 900;">{{ rand(18, 32) }}</div>
    <div style="background: rgba(0,0,0,0.1); padding: 4px 12px; border-radius: 20px; display: inline-block; font-size: 0.75rem; font-weight: 800;">↑ 3 esta semana</div>
  </div>

  <div class="stat-card" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF5252 100%); padding: 28px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(255, 107, 107, 0.3); transition: all 0.3s; cursor: pointer;">
    <div style="font-size: 36px; margin-bottom: 12px;">🔥</div>
    <p style="font-size: 0.9rem; color: white; margin-bottom: 8px; font-weight: 700; opacity: 0.9;">Racha Actual</p>
    <div style="font-size: 2.4rem; font-family: 'Baloo 2', cursive; color: white; margin-bottom: 8px; font-weight: 900;">{{ rand(3, 15) }}</div>
    <div style="background: rgba(255,255,255,0.25); padding: 4px 12px; border-radius: 20px; display: inline-block; font-size: 0.75rem; font-weight: 800; color: white;">🎯 Sigue así!</div>
  </div>

  <div class="stat-card" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%); padding: 28px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3); transition: all 0.3s; cursor: pointer;">
    <div style="font-size: 36px; margin-bottom: 12px;">⭐</div>
    <p style="font-size: 0.9rem; color: white; margin-bottom: 8px; font-weight: 700; opacity: 0.9;">Puntos Totales</p>
    <div style="font-size: 2.4rem; font-family: 'Baloo 2', cursive; color: white; margin-bottom: 8px; font-weight: 900;">{{ rand(240, 480) }}</div>
    <div style="background: rgba(255,255,255,0.25); padding: 4px 12px; border-radius: 20px; display: inline-block; font-size: 0.75rem; font-weight: 800; color: white;">Nivel {{ rand(5, 12) }}</div>
  </div>

  <div class="stat-card" style="background: linear-gradient(135deg, #4ECDC4 0%, #34B8A0 100%); padding: 28px; border-radius: var(--radius-xl); box-shadow: 0 8px 24px rgba(78, 205, 196, 0.3); transition: all 0.3s; cursor: pointer;">
    <div style="font-size: 36px; margin-bottom: 12px;">🎮</div>
    <p style="font-size: 0.9rem; color: white; margin-bottom: 8px; font-weight: 700; opacity: 0.9;">Juegos Jugados</p>
    <div style="font-size: 2.4rem; font-family: 'Baloo 2', cursive; color: white; margin-bottom: 8px; font-weight: 900;">{{ rand(8, 24) }}</div>
    <div style="background: rgba(255,255,255,0.25); padding: 4px 12px; border-radius: 20px; display: inline-block; font-size: 0.75rem; font-weight: 800; color: white;">+2 hoy</div>
  </div>
</div>
@endsection