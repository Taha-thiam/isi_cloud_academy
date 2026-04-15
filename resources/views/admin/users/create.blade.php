@extends('layouts.app')

@section('title', 'Nouvel étudiant')

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
            <h1 class="sec-title" style="margin: 0;">Nouvel étudiant</h1>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Prénom</label>
                        <input type="text" name="firstname" class="form-input" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--border2); border-radius: var(--rs);" value="{{ old('firstname') }}" required>
                        @error('firstname') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Nom</label>
                        <input type="text" name="lastname" class="form-input" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--border2); border-radius: var(--rs);" value="{{ old('lastname') }}" required>
                        @error('lastname') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Identifiant de connexion</label>
                    <input type="text" name="login" class="form-input" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--border2); border-radius: var(--rs);" value="{{ old('login') }}" required>
                    @error('login') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Mot de passe</label>
                        <input type="password" name="password" class="form-input" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--border2); border-radius: var(--rs);" required>
                        @error('password') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Niveau</label>
                        <select name="niveau" class="cfg-sel" style="width: 100%;" required>
                            <option value="bachelor" {{ old('niveau') === 'bachelor' ? 'selected' : '' }}>Licence (L1-L3)</option>
                            <option value="master" {{ old('niveau') === 'master' ? 'selected' : '' }}>Master (M1-M2)</option>
                        </select>
                        @error('niveau') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Classe / Promotion</label>
                        <input type="text" name="classe" class="form-input" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--border2); border-radius: var(--rs);" value="{{ old('classe') }}" placeholder="ex: L3 Cloud 2024-25">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 11px; color: var(--text2); font-weight: 700; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; display: block;">Rôle</label>
                        <select name="role" class="cfg-sel" style="width: 100%;" required>
                            <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Étudiant</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin / Enseignant</option>
                        </select>
                        @error('role') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
@endsection
