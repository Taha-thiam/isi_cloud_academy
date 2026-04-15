@extends('layouts.app')

@section('title', 'Gestion des étudiants')

@push('styles')
    <style>
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: .5rem;
        }
        .search-bar {
            background: #fff;
            border: 1.5px solid var(--border2);
            border-radius: var(--rs);
            color: var(--text);
            padding: 9px 14px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            width: 260px;
            box-shadow: var(--shadow);
        }
        .search-bar:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30,64,175,0.08);
        }
    </style>
@endpush

@section('content')
    <div class="sec-title">Gestion des étudiants</div>
    <div class="sec-sub">Inscrire et gérer les comptes étudiants Licence &amp; Master</div>

    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <x-stat-card icon="👥" :value="$stats['total']" label="Total étudiants" color="#1e40af" />
        <x-stat-card icon="✅" :value="$stats['active']" label="Actifs" color="#16a34a" />
        <x-stat-card icon="🎓" :value="$stats['bachelor']" label="Licence" color="#2563eb" />
        <x-stat-card icon="🏅" :value="$stats['master']" label="Master" color="#ea580c" />
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 8px; flex: 1;">
            <input type="text" name="search" class="search-bar" placeholder="🔍 Rechercher un étudiant..." value="{{ request('search') }}">
            <select name="niveau" class="cfg-sel" style="width: 140px;" onchange="this.form.submit()">
                <option value="">Tous niveaux</option>
                <option value="bachelor" {{ request('niveau') === 'bachelor' ? 'selected' : '' }}>Licence</option>
                <option value="master" {{ request('niveau') === 'master' ? 'selected' : '' }}>Master</option>
            </select>
            <select name="classe" class="cfg-sel" style="width: 175px;" onchange="this.form.submit()">
                <option value="">Toutes promos</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe }}" {{ request('classe') === $classe ? 'selected' : '' }}>{{ $classe }}</option>
                @endforeach
            </select>
            <select name="active" class="cfg-sel" style="width: 130px;" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <option value="true" {{ request('active') === 'true' ? 'selected' : '' }}>Actifs</option>
                <option value="false" {{ request('active') === 'false' ? 'selected' : '' }}>Inactifs</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filtrer</button>
            @if(request()->anyFilled(['search', 'niveau', 'classe', 'active']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Réinitialiser</a>
            @endif
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Ajouter étudiant</a>
    </div>

    <div class="card">
        @if($users->count() > 0)
            <table class="tbl" style="width: 100%; border-collapse: collapse;">
                <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Login</th>
                    <th>Niveau</th>
                    <th>Classe / Promo</th>
                    <th>XP</th>
                    <th>Quiz</th>
                    <th>Moyenne</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, #1a8a4a, #22c065); display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; color: #fff;">
                                    {{ $user->initials }}
                                </div>
                                <span style="font-weight: 600;">{{ $user->full_name }}</span>
                            </div>
                        </td>
                        <td style="color: var(--text2); font-family: 'JetBrains Mono', monospace; font-size: 12px;">{{ $user->login }}</td>
                        <td><x-niveau-pill :niveau="$user->niveau" /></td>
                        <td style="font-size: 12px;">{{ $user->classe ?? '—' }}</td>
                        <td style="font-weight: 700; color: var(--uahb);">{{ $user->xp }}</td>
                        <td style="font-weight: 600;">{{ $user->quiz_sessions_count }}</td>
                        <td>
                            @if($user->quiz_sessions_avg_grade)
                                <x-grade-pill :grade="round($user->quiz_sessions_avg_grade, 1)" />
                            @else
                                <span style="color: var(--text3);">—</span>
                            @endif
                        </td>
                        <td>
                            @if($user->active)
                                <span class="pill pill-green">Actif</span>
                            @else
                                <span class="pill pill-red">Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-secondary">👁</a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-secondary">✏️</a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-active', $user) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $user->active ? 'btn-danger' : 'btn-success' }}">
                                            {{ $user->active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="margin-top: 1.5rem;">
                {{ $users->withQueryString()->links() }}
            </div>
        @else
            <x-empty-state
                icon="👥"
                title="Aucun étudiant trouvé"
                message="Aucun étudiant ne correspond à vos critères de recherche."
            />
        @endif
    </div>
@endsection
