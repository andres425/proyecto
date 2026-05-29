<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartLearn — Sistema Inteligente</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* Estilos globales idénticos al smartlearn original */
    :root {
      --primary: #6C4FD4; --primary-light: #8B72E8; --primary-dark: #4A34A8; --secondary: #FF6B6B;
      --accent-yellow: #FFD93D; --accent-green: #6BCB77; --accent-blue: #4D96FF; --accent-orange: #FF9F43;
      --bg-main: #F0EEFF; --bg-card: #FFFFFF; --text-dark: #2D2B55; --text-medium: #5A587A; --text-light: #9896B0;
      --shadow-soft: 0 8px 30px rgba(108,79,212,0.15); --shadow-card: 0 4px 20px rgba(108,79,212,0.12);
      --radius-xl: 24px; --radius-lg: 18px; --radius-md: 12px; --radius-sm: 8px;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Nunito', sans-serif; background: var(--bg-main); color: var(--text-dark); min-height: 100vh; overflow-x: hidden; }
    
    .bg-stars { position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 0; }
    .star { position: absolute; font-size: 16px; opacity: 0.07; animation: drift linear infinite; bottom: -20px; }
    @keyframes drift {
      0% { transform: translateY(0) rotate(0deg); opacity: 0; }
      10% { opacity: 0.07; }
      100% { transform: translateY(-105vh) rotate(360deg); opacity: 0; }
    }

    /* Estructura Login */
    .login-screen { display: flex; align-items: center; justify-content: center; min-height: 100vh; width: 100%; position: relative; z-index: 10; padding: 20px; }
    .login-card { background: white; padding: 2.5rem; border-radius: var(--radius-xl); box-shadow: 0 12px 40px rgba(108,79,212,0.25); width: 100%; max-width: 420px; text-align: center; border: 3px solid var(--primary-light); }
    .alert-message { background: #FFEAEF; color: var(--secondary); padding: 10px; border-radius: var(--radius-sm); font-size: 0.85rem; font-weight: 700; margin-bottom: 15px; }

    /* Estructura Dashboard */
    .navbar { background: var(--primary); padding: 0 2rem; display: flex; align-items: center; justify-content: space-between; height: 68px; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 20px rgba(108,79,212,0.4); }
    .nav-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
    .logo-icon { width: 44px; height: 44px; background: var(--accent-yellow); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; }
    .logo-text { font-family: 'Baloo 2', cursive; font-weight: 800; font-size: 1.6rem; color: white; }
    .logo-text span { color: var(--accent-yellow); }
    .nav-center { display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); border-radius: 50px; padding: 6px 10px; }
    .nav-btn { padding: 8px 18px; border-radius: 50px; font-weight: 700; font-size: 0.88rem; text-decoration: none; color: rgba(255,255,255,0.85); display: flex; align-items: center; gap: 6px; }
    .nav-btn.active, .nav-btn:hover { background: white; color: var(--primary); }
    .nav-right { display: flex; align-items: center; gap: 14px; }
    .xp-badge { background: var(--accent-yellow); color: var(--text-dark); font-weight: 800; font-size: 0.85rem; padding: 6px 14px; border-radius: 50px; }
    .avatar-nav { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; background: linear-gradient(135deg, #FF6B6B, #FF9F43); border: 3px solid var(--accent-yellow); color:white; }

    .layout { display: flex; min-height: calc(100vh - 68px); }
    .sidebar { width: 82px; background: white; border-right: 2px solid rgba(108,79,212,0.1); display: flex; flex-direction: column; align-items: center; padding: 1.5rem 0; gap: 8px; position: sticky; top: 68px; height: calc(100vh - 68px); }
    .sidebar-item { width: 56px; height: 56px; border-radius: var(--radius-md); display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; font-size: 22px; gap: 2px; transition: all 0.2s; background: transparent; border: none; }
    .sidebar-item span.label { font-size: 9px; font-weight: 700; color: var(--text-light); }
    .sidebar-item:hover, .sidebar-item.active { background: var(--bg-main); transform: scale(1.05); }
    .sidebar-item.active span.label { color: var(--primary); }
    .main { flex: 1; padding: 2rem; overflow-y: auto; position: relative; z-index: 1; }

    /* Estilos compartidos */
    .welcome-banner { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 60%, #A78BFA 100%); border-radius: var(--radius-xl); padding: 2rem 2rem 0 2rem; display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 1.5rem; overflow: hidden; min-height: 180px; }
    .prof-banner { background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); padding-bottom: 2rem; }
    .welcome-text h1 { font-family: 'Baloo 2', cursive; font-size: 2rem; color: white; line-height: 1.1; margin-bottom: 6px; }
    .welcome-text h1 span { color: var(--accent-yellow); }
    .streak-chip { display: inline-flex; background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; margin-top: 10px; color: white; }
    .char { font-size: 80px; animation: floatChar 3s ease-in-out infinite; }
    @keyframes floatChar { 0%, 100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-10px) rotate(2deg); } }

    .announcement-section { background: white; border-radius: var(--radius-xl); padding: 1.5rem; box-shadow: var(--shadow-card); margin-bottom: 1.5rem; border: 3px dashed var(--primary-light); }
    .announcement-card { background: var(--bg-main); padding: 12px 16px; border-radius: var(--radius-md); margin-top: 10px; border-left: 5px solid var(--accent-orange); display: flex; justify-content: space-between; align-items: center; }
    .announcement-meta { font-size: 0.8rem; font-weight: 800; color: var(--primary); text-transform: uppercase; }
    .announcement-body { font-size: 0.95rem; font-weight: 700; color: var(--text-dark); margin-top: 2px; }
    .no-announcements { font-style: italic; color: var(--text-light); font-size: 0.9rem; text-align: center; padding: 10px 0; }

    .xp-level-section { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: var(--radius-xl); padding: 1.2rem; color: white; margin-bottom: 1.5rem; }
    .xp-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .level-tag { background: var(--accent-yellow); color: var(--text-dark); font-weight: 800; padding: 3px 10px; border-radius: 50px; font-size: 0.8rem; }
    .xp-bar { height: 12px; background: rgba(255,255,255,0.25); border-radius: 6px; overflow: hidden; margin-bottom: 6px; }
    .xp-fill { height: 100%; background: var(--accent-yellow); width: 68%; }
    .xp-numbers { display: flex; justify-content: space-between; font-size: 0.75rem; opacity: 0.9; font-weight: 700; }
    
    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
    .stat-card { background: white; border-radius: var(--radius-lg); padding: 1rem; display: flex; flex-direction: column; box-shadow: var(--shadow-card); }
    .stat-icon { font-size: 24px; margin-bottom: 4px; }
    .stat-value { font-family: 'Baloo 2', cursive; font-size: 1.5rem; font-weight: 800; color: var(--text-dark); }
    
    .subjects-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
    .subject-card { border-radius: var(--radius-xl); padding: 1.2rem 1rem; display: flex; flex-direction: column; align-items: center; gap: 8px; border: none; transition: transform 0.2s; width: 100%; color: white; text-decoration: none; text-align: center;}
    .subject-card:hover { transform: translateY(-4px); }
    .subject-card.math { background: linear-gradient(145deg, #4D96FF, #3A7BD5); }
    .subject-card.spanish { background: linear-gradient(145deg, #FF6B6B, #E84D4D); }
    .subject-card.science { background: linear-gradient(145deg, #6BCB77, #4DAF59); }

    .form-group { margin-bottom: 14px; display: flex; flex-direction: column; text-align: left; }
    .form-group label { font-weight: 700; font-size: 0.88rem; color: var(--text-medium); margin-bottom: 4px; }
    .form-control { border: 2px solid #E6E4F0; padding: 10px; border-radius: var(--radius-md); font-family: 'Nunito', sans-serif; font-weight: 600; outline: none; }
    .form-control:focus { border-color: var(--primary-light); }
    .btn-block { width: 100%; background: var(--primary); color: white; font-family: 'Baloo 2', cursive; font-weight: 800; font-size: 1.1rem; padding: 10px; border: none; border-radius: var(--radius-md); cursor: pointer; text-align:center; text-decoration:none; display:inline-block; }
    .btn-block:hover { background: var(--primary-dark); }

    .toast { position: fixed; bottom: 2rem; right: 2rem; background: white; border-radius: var(--radius-lg); padding: 1rem; display: flex; align-items: center; gap: 12px; box-shadow: 0 8px 30px rgba(108,79,212,0.25); border: 2px solid var(--primary); z-index: 1000; }
  </style>
</head>
<body>

  <div class="bg-stars" aria-hidden="true">
    <div class="star" style="left:5%; animation-duration:18s;">⭐</div>
    <div class="star" style="left:25%; animation-duration:14s;">✨</div>
    <div class="star" style="left:70%; animation-duration:20s;">🌟</div>
  </div>

  @if(!Session::has('user_role'))
    
    @yield('auth-content')

  @else
    
    <div class="app-container">
      <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="nav-logo">
          <div class="logo-icon">🚀</div>
          <span class="logo-text">Smart<span>Learn</span></span>
        </a>

        <div class="nav-center">
          <a href="{{ route('dashboard') }}" class="nav-btn {{ Route::is('dashboard') ? 'active' : '' }}">🏠 Inicio</a>
          @if(Session::get('user_role') === 'estudiante')
            <a href="{{ route('dashboard.ia') }}" class="nav-btn {{ Route::is('dashboard.ia') ? 'active' : '' }}">🤖 Tutor IA</a>
          @endif
        </div>

        <div class="nav-right">
          <div class="xp-badge">
            {{ Session::get('user_role') === 'estudiante' ? '⚡ 1.280 XP' : '🍎 Modo Aula' }}
          </div>
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" style="background:none; border:none; cursor:pointer;" title="Cerrar Sesión">
                  <div class="avatar-nav">{{ Session::get('user_role') === 'estudiante' ? '🦊' : '👨‍🏫' }}</div>
              </button>
          </form>
        </div>
      </nav>

      <div class="layout">
        <aside class="sidebar">
          <a href="{{ route('dashboard') }}" class="sidebar-item {{ Route::is('dashboard') ? 'active' : '' }}">
              <span>🏠</span><span class="label">Inicio</span>
          </a>
          @if(Session::get('user_role') === 'estudiante')
              <a href="{{ route('dashboard.ia') }}" class="sidebar-item {{ Route::is('dashboard.ia') ? 'active' : '' }}">
                  <span>🤖</span><span class="label">Tutor IA</span>
              </a>
          @endif
        </aside>

        <main class="main">
          @yield('main-content')
        </main>
      </div>
    </div>
  @endif

  @if(Session::has('success'))
    <div class="toast" id="laravelToast">
      <div class="toast-text">
        <strong>¡Acción Realizada!</strong>
        <span>{{ Session::get('success') }}</span>
      </div>
    </div>
    <script>
      setTimeout(() => { document.getElementById('laravelToast').style.display = 'none'; }, 3000);
    </script>
  @endif

</body>
</html>