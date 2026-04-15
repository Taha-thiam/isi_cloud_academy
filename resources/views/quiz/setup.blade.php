@extends('layouts.app')

@section('title', 'Configuration du quiz')

@push('styles')
    <style>
        .quiz-config-card {
            max-width: 780px;
            margin: 0 auto;
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
        }
        .qcfg-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: .4rem;
            letter-spacing: -.3px;
        }
        .qcfg-sub {
            font-size: 13px;
            color: var(--text2);
            margin-bottom: 1.75rem;
        }
        .topic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 8px;
            margin-bottom: 1.5rem;
        }
        .topic-card {
            padding: 9px 11px;
            border-radius: var(--rs);
            border: 1.5px solid var(--border);
            cursor: pointer;
            transition: all .15s;
            display: flex;
            align-items: center;
            gap: 7px;
            background: #fff;
        }
        .topic-card.sel {
            box-shadow: 0 0 0 3px rgba(30,64,175,0.1);
        }
        .cfg-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: .75rem;
            margin-bottom: 1.25rem;
        }
        .cfg-lbl {
            font-size: 11px;
            color: var(--text2);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 5px;
        }
        .cfg-sel {
            width: 100%;
            background: #fff;
            border: 1.5px solid var(--border2);
            border-radius: var(--rs);
            color: var(--text);
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            cursor: pointer;
            box-shadow: var(--shadow);
        }
        .btn-launch {
            width: 100%;
            padding: 14px;
            border-radius: var(--rs);
            background: linear-gradient(135deg, #1e40af, #f97316);
            color: #fff;
            border: none;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: all .15s;
            box-shadow: 0 4px 18px rgba(30,64,175,0.3);
        }
        .btn-launch:hover {
            background: linear-gradient(135deg, #1a37a0, #ea580c);
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(249,115,22,0.35);
        }
        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-bottom: 10px;
            background: #fff5f5;
            border: 1px solid #fecaca;
            border-radius: var(--rs);
            padding: 8px 12px;
        }
    </style>
@endpush

@section('content')
    <div class="quiz-config-card">
        <div class="qcfg-title">Configurer votre quiz</div>
        <div class="qcfg-sub">Sélectionnez les thèmes, votre niveau et les paramètres de session</div>

        <form method="POST" action="{{ route('quiz.start') }}" id="quiz-setup-form">
            @csrf

            <div class="card-title" style="margin-bottom: .6rem;">
                Thèmes
                <span style="color: var(--text3); font-weight: 400; text-transform: none; letter-spacing: 0; font-size: 11px;">
                    (cliquez pour sélectionner/désélectionner)
                </span>
            </div>

            @error('topics')
            <div class="error-message">⚠️ {{ $message }}</div>
            @enderror

            <div class="topic-grid" id="topic-chips">
                @foreach($topics as $topic)
                    <div class="topic-card sel"
                         data-topic-id="{{ $topic->id }}"
                         onclick="toggleTopic(this, {{ $topic->id }})"
                         style="border-color: {{ $topic->color }};">
                        <span class="topic-ico">{{ $topic->icon }}</span>
                        <span class="topic-name">{{ $topic->label }}</span>
                        <input type="checkbox" name="topics[]" value="{{ $topic->id }}" checked style="display: none;">
                    </div>
                @endforeach
            </div>

            <div class="cfg-row">
                <div>
                    <div class="cfg-lbl">Nb de questions</div>
                    <select name="question_count" class="cfg-sel" id="question-count">
                        <option value="10">10 questions (~15 min)</option>
                        <option value="20" selected>20 questions (~30 min)</option>
                        <option value="30">30 questions (~1h)</option>
                        <option value="40">40 questions (2h exam)</option>
                    </select>
                </div>
                <div>
                    <div class="cfg-lbl">Durée</div>
                    <select name="duration" class="cfg-sel">
                        <option value="900">15 minutes</option>
                        <option value="1800">30 minutes</option>
                        <option value="3600">1 heure</option>
                        <option value="7200" selected>2 heures</option>
                        <option value="0">Sans limite</option>
                    </select>
                </div>
                <div>
                    <div class="cfg-lbl">Mode</div>
                    <select name="mode" class="cfg-sel" id="quiz-mode">
                        <option value="train" selected>Entraînement (correction immédiate)</option>
                        <option value="exam">Examen (correction à la fin)</option>
                    </select>
                </div>
            </div>

            <div class="cfg-row" style="margin-bottom: 1.5rem;">
                <div>
                    <div class="cfg-lbl">Niveau</div>
                    <select name="level" class="cfg-sel" id="level-filter">
                        <option value="all" selected>Tous niveaux</option>
                        <option value="easy">Licence — Fondamentaux</option>
                        <option value="medium">Licence/Master — Intermédiaire</option>
                        <option value="hard">Master — Avancé</option>
                    </select>
                </div>
                <div>
                    <div class="cfg-lbl">Ordre</div>
                    <select name="order" class="cfg-sel">
                        <option value="random" selected>Aléatoire</option>
                        <option value="topic">Par thème</option>
                    </select>
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <div id="qz-count-info" style="font-size: 13px; color: var(--text2); padding-bottom: 9px; font-weight: 500;">
                        — questions disponibles
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-launch">🚀 Démarrer le quiz</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        let selectedTopics = new Set(@json($topics->pluck('id')));

        function toggleTopic(element, topicId) {
            const checkbox = element.querySelector('input[type="checkbox"]');

            if (selectedTopics.has(topicId)) {
                if (selectedTopics.size <= 1) {
                    alert('Veuillez sélectionner au moins un thème.');
                    return;
                }
                selectedTopics.delete(topicId);
                element.classList.remove('sel');
                checkbox.checked = false;
            } else {
                selectedTopics.add(topicId);
                element.classList.add('sel');
                checkbox.checked = true;
            }

            updateQuestionCount();
        }

        function updateQuestionCount() {
            const topics = Array.from(selectedTopics);

            if (topics.length === 0) {
                document.getElementById('qz-count-info').textContent = '0 / 0 disponibles';
                return;
            }

            fetch('{{ route("quiz.count") }}?' + new URLSearchParams({
                topics: topics,
                level: document.getElementById('level-filter').value
            }))
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('question-count');
                    const max = Math.min(parseInt(select.value), data.available);
                    document.getElementById('qz-count-info').textContent =
                        `${max} / ${data.available} disponibles`;
                })
                .catch(err => {
                    console.error('Erreur AJAX:', err);
                    document.getElementById('qz-count-info').textContent = 'Erreur de chargement';
                });
        }

        document.getElementById('level-filter').addEventListener('change', updateQuestionCount);
        document.getElementById('question-count').addEventListener('change', updateQuestionCount);

        updateQuestionCount();
    </script>
@endpush
