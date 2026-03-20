@extends('layouts.guest')

@section('content')
<div class="auth-box">
    <h2 style="text-align: center; color: #1e293b; margin-bottom: 20px;">Connexion Admin</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus style="color: #000000 !important; background: #ffffff !important; border: 2px solid #cbd5e1 !important;">
        </div>

        <div style="margin-top: 15px;">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required style="color: #000000 !important; background: #ffffff !important; border: 2px solid #cbd5e1 !important;">
        </div>

        <div style="margin-top: 10px; display: flex; align-items: center; gap: 10px;">
            <input id="remember_me" type="checkbox" name="remember" style="width: auto; margin: 0;">
            <span style="font-size: 0.9rem; color: #475569;">Se souvenir de moi</span>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn-submit">
                Se connecter
            </button>
        </div>

        @if ($errors->any())
            <div style="margin-top: 15px; color: #dc2626; font-size: 0.9rem;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    </form>
</div>
@endsection