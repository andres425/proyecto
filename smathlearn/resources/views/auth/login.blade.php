@extends('layouts.app')

@section('auth-content')
<div class="login-screen">
  <div class="login-card">
    <div class="logo-icon" style="margin: 0 auto 15px auto; font-size: 2rem;">🚀</div>
    <h2 style="font-family: 'Baloo 2', cursive; font-size: 1.8rem; margin-bottom: 5px;">SmartLearn Portal</h2>
    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 20px;">Por favor, introduce tus credenciales para acceder</p>
    
    @if($errors->has('auth_error'))
      <div class="alert-message">{{ $errors->first('auth_error') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Usuario</label>
        <input type="text" name="user" class="form-control" placeholder="Escribe 'estudiante' o 'profesor'" required autocomplete="off">
      </div>
      
      <div class="form-group">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" placeholder="Escribe '123456'" required>
      </div>

      <button type="submit" class="btn-block" style="margin-top: 10px;">🎮 Entrar al Entorno</button>
    </form>
  </div>
</div>
@endsection