@extends('layouts.app')

@section('title', 'Modifier l\'étudiant')

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
            <h1 class="sec-title" style="margin: 0;">Modifier {{ $user->full_name }}</h1>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="firstname" class="form-input" value="{{ old('firstname', $user->firstname) }}" required>
                        @error('firstname') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom</label>
                        <input type="text" name="lastname" class="form-input" value="{{ old('lastname', $user->lastname) }}" required>
                        @error('lastname') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Identifiant de connexion</label>
                    <input type="text" name="login" class="form-input" value="{{ old('login', $user->login) }}" required>
                    @error('login') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Mot de passe <span style="font-weight: 400; text-transform: none;">(laisser vide pour ne pas changer)</span></label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••">
                    @error('password') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Niveau</label>
                        <select name="niveau" class="cfg-sel" required>
                            <option value="bachelor" {{ old('niveau', $user->niveau) === 'bachelor' ? 'selected' : '' }}>Licence (L1-L3)</option>
                            <option value="master" {{ old('niveau', $user->niveau) === 'master' ? 'selected' : '' }}>Master (M1-M2)</option>
                            <option value="admin" {{ old('niveau', $user->niveau) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Classe / Promotion</label>
                        <input type="text" name="classe" class="form-input" value="{{ old('classe', $user->classe) }}">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="cfg-sel" required>
                            <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Étudiant</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin / Enseignant</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Statut</label>
                        <select name="active" class="cfg-sel">
                            <option value="1" {{ old('active', $user->active) ? 'selected' : '' }}>Actif</option>
                            <option value="0" {{ !old('active', $user->active) ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection
