@extends('layouts.app')

@section('title', 'Nouvelle question')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
            <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
            <h1 class="sec-title" style="margin: 0;">Nouvelle question</h1>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('admin.questions.store') }}">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Thème</label>
                        <select name="topic_id" class="cfg-sel" style="width: 100%;" required>
                            <option value="">Sélectionner un thème</option>
                            @foreach($topics as $topic)
                                <option value="{{ $topic->id }}" {{ old('topic_id') == $topic->id ? 'selected' : '' }}>
                                    {{ $topic->icon }} {{ $topic->label }}
                                </option>
                            @endforeach
                        </select>
                        @error('topic_id') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Niveau</label>
                        <select name="level" class="cfg-sel" style="width: 100%;" required>
                            <option value="easy" {{ old('level') === 'easy' ? 'selected' : '' }}>Facile (Licence)</option>
                            <option value="medium" {{ old('level') === 'medium' ? 'selected' : '' }}>Moyen (Intermédiaire)</option>
                            <option value="hard" {{ old('level') === 'hard' ? 'selected' : '' }}>Difficile (Master)</option>
                        </select>
                        @error('level') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Question</label>
                    <textarea name="question_text" class="form-input" style="width: 100%; min-height: 100px;" required>{{ old('question_text') }}</textarea>
                    @error('question_text') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Code snippet (optionnel)</label>
                    <textarea name="code_snippet" class="form-input" style="width: 100%; font-family: 'JetBrains Mono', monospace; min-height: 120px;" placeholder="Code JSON, YAML, bash...">{{ old('code_snippet') }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Options de réponse</label>
                    @foreach(['A', 'B', 'C', 'D'] as $index => $letter)
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                            <span style="width: 24px; font-weight: 700;">{{ $letter }}</span>
                            <input type="text" name="options[]" class="form-input" style="flex: 1;" value="{{ old('options.'.$index) }}" required>
                        </div>
                    @endforeach
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Bonne réponse</label>
                    <select name="correct_option_index" class="cfg-sel" style="width: 100%;" required>
                        <option value="">Sélectionner la bonne réponse</option>
                        <option value="0" {{ old('correct_option_index') === '0' ? 'selected' : '' }}>A</option>
                        <option value="1" {{ old('correct_option_index') === '1' ? 'selected' : '' }}>B</option>
                        <option value="2" {{ old('correct_option_index') === '2' ? 'selected' : '' }}>C</option>
                        <option value="3" {{ old('correct_option_index') === '3' ? 'selected' : '' }}>D</option>
                    </select>
                    @error('correct_option_index') <span style="color: var(--red); font-size: 11px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Explication (optionnelle)</label>
                    <textarea name="explanation" class="form-input" style="width: 100%; min-height: 80px;" placeholder="Explication affichée après la réponse">{{ old('explanation') }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}>
                        <span>Question active</span>
                    </label>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Créer la question</button>
                </div>
            </form>
        </div>
    </div>
@endsection
