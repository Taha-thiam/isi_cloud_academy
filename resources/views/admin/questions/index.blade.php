@extends('layouts.app')

@section('title', 'Gestion des questions')

@section('content')
    <div class="sec-title">Gestion des questions</div>
    <div class="sec-sub">Créer et gérer les questions du quiz</div>

    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <x-stat-card icon="❓" :value="$stats['total']" label="Total questions" color="#1e40af" />
        <x-stat-card icon="✅" :value="$stats['active']" label="Actives" color="#16a34a" />
        <x-stat-card icon="🟢" :value="$stats['by_level']['easy']" label="Faciles" color="#16a34a" />
        <x-stat-card icon="🟡" :value="$stats['by_level']['medium']" label="Moyennes" color="#d97706" />
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.questions.index') }}" style="display: flex; gap: 8px; flex: 1;">
            <input type="text" name="search" class="search-bar" placeholder="🔍 Rechercher une question..." value="{{ request('search') }}">

            <select name="topic" class="cfg-sel" onchange="this.form.submit()">
                <option value="">Tous les thèmes</option>
                @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ request('topic') == $topic->id ? 'selected' : '' }}>{{ $topic->label }}</option>
                @endforeach
            </select>

            <select name="level" class="cfg-sel" onchange="this.form.submit()">
                <option value="">Tous niveaux</option>
                <option value="easy" {{ request('level') === 'easy' ? 'selected' : '' }}>Facile</option>
                <option value="medium" {{ request('level') === 'medium' ? 'selected' : '' }}>Moyen</option>
                <option value="hard" {{ request('level') === 'hard' ? 'selected' : '' }}>Difficile</option>
            </select>

            <button type="submit" class="btn btn-secondary">Filtrer</button>
            @if(request()->anyFilled(['search', 'topic', 'level']))
                <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Réinitialiser</a>
            @endif
        </form>

        <a href="{{ route('admin.questions.create') }}" class="btn btn-primary">+ Nouvelle question</a>
    </div>

    <div class="card">
        @if($questions->count() > 0)
            <table class="tbl" style="width: 100%;">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Thème</th>
                    <th>Niveau</th>
                    <th>Question</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($questions as $question)
                    <tr>
                        <td style="color: var(--text3); font-weight: 600;">#{{ $question->id }}</td>
                        <td>
                                <span style="display: flex; align-items: center; gap: 5px;">
                                    <span>{{ $question->topic->icon }}</span>
                                    <span>{{ $question->topic->label }}</span>
                                </span>
                        </td>
                        <td>
                            @php
                                $levelConfig = [
                                    'easy' => ['class' => 'pill-green', 'label' => 'Facile'],
                                    'medium' => ['class' => 'pill-amber', 'label' => 'Moyen'],
                                    'hard' => ['class' => 'pill-red', 'label' => 'Difficile'],
                                ][$question->level];
                            @endphp
                            <span class="pill {{ $levelConfig['class'] }}">{{ $levelConfig['label'] }}</span>
                        </td>
                        <td style="max-width: 400px;">
                            {{ Str::limit($question->question_text, 80) }}
                        </td>
                        <td>
                            @if($question->active)
                                <span class="pill pill-green">Active</span>
                            @else
                                <span class="pill pill-red">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('admin.questions.edit', $question) }}" class="btn btn-sm btn-secondary">✏️</a>
                                <form action="{{ route('admin.questions.toggle-active', $question) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $question->active ? 'btn-danger' : 'btn-success' }}">
                                        {{ $question->active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.questions.duplicate', $question) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-secondary">📋</button>
                                </form>
                                <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cette question ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="margin-top: 1.5rem;">
                {{ $questions->withQueryString()->links() }}
            </div>
        @else
            <x-empty-state
                icon="❓"
                title="Aucune question"
                message="Aucune question ne correspond à vos critères."
            />
        @endif
    </div>
@endsection
