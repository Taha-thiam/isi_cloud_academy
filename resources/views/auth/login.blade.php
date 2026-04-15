@extends('layouts.guest')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Identifiant</label>
            <input type="text" name="login" class="form-input" placeholder="Votre identifiant" value="{{ old('login') }}" required autofocus>
        </div>

        <div class="form-group">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-input" placeholder="••••••••" required>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
            <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px;">
            <label for="remember" style="font-size: 13px; color: var(--text2);">Se souvenir de moi</label>
        </div>

        @if($errors->has('login'))
            <div class="login-error">
                ⚠️ {{ $errors->first('login') }}
            </div>
        @endif

        <button type="submit" class="btn-login">Se connecter →</button>
    </form>

    <div class="login-hint" style="margin-top: 1.25rem; font-size: 11.5px; color: var(--text3); background: var(--bg3); border-radius: var(--rs); padding: 10px 12px; border: 1px solid rgba(30,64,175,0.12);">
        <b>Démo :</b> admin / isi2024<br>
        <span style="font-size: 10px;">Ou contactez votre administrateur</span>
    </div>
@endsection
