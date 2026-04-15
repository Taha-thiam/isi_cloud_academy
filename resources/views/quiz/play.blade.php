@extends('layouts.app')

@section('title', 'Quiz en cours')

@push('styles')
    <style>
        .quiz-hdr {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            padding: .875rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 14px;
            max-width: 860px;
            margin: 0 auto 1.25rem;
            box-shadow: var(--shadow);
        }
        .qh-counter {
            font-size: 12px;
            color: var(--text2);
            font-weight: 600;
            min-width: 70px;
        }
        .qh-prog {
            flex: 1;
            height: 5px;
            background: var(--bg3);
            border-radius: 3px;
        }
        .qh-fill {
            height: 5px;
            background: #1e40af;
            border-radius: 3px;
            transition: width .3s;
        }
        .qh-timer {
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 500;
            background: var(--bg3);
            border: 1.5px solid var(--border2);
            padding: 4px 11px;
            border-radius: var(--rs);
            white-space: nowrap;
            color: var(--text);
        }
        .qh-timer.warn {
            color: var(--red);
            background: #fff5f5;
            border-color: #fca5a5;
        }
        .q-wrap {
            max-width: 860px;
            margin: 0 auto;
        }
        .q-card {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 16px;
            padding: 1.75rem;
            margin-bottom: 1rem;
            box-shadow: var(--shadow);
        }
        .q-topic-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: .875rem;
        }
        .q-lvl {
            display: inline-block;
            font-size: 10px;
            padding: 2px 7px;
            border-radius: 8px;
            margin-left: 6px;
            font-weight: 700;
            vertical-align: middle;
        }
        .lvl-easy { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .lvl-medium { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .lvl-hard { background: #fff5f5; color: #dc2626; border: 1px solid #fecaca; }
        .q-text {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            line-height: 1.65;
            margin-bottom: 1.1rem;
        }
        .q-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            background: #0f172a;
            border: 1px solid #1e3a5f;
            border-radius: var(--rs);
            padding: 14px 16px;
            margin-bottom: 1.1rem;
            color: #94a3b8;
            white-space: pre;
            overflow-x: auto;
            line-height: 1.7;
        }
        .opts {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .opt {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: var(--bg3);
            border: 1.5px solid var(--border);
            border-radius: var(--rs);
            padding: 12px 14px;
            cursor: pointer;
            transition: all .15s;
        }
        .opt:hover:not(.locked) {
            border-color: #1e40af;
            background: #eef1fb;
            box-shadow: 0 0 0 3px rgba(30,64,175,0.07);
        }
        .opt-l {
            width: 26px;
            height: 26px;
            min-width: 26px;
            border-radius: 50%;
            border: 1.5px solid var(--border2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: var(--text2);
            background: #fff;
            transition: all .15s;
        }
        .opt-t {
            font-size: 14px;
            color: var(--text);
            padding-top: 3px;
            line-height: 1.5;
        }
        .opt.sel {
            border-color: #1e40af;
            background: #eef1fb;
        }
        .opt.sel .opt-l {
            background: #1e40af;
            border-color: #1e40af;
            color: #fff;
        }
        .opt.ok {
            border-color: #16a34a;
            background: #f0fdf4;
        }
        .opt.ok .opt-l {
            background: #16a34a;
            border-color: #16a34a;
            color: #fff;
        }
        .opt.ko {
            border-color: #dc2626;
            background: #fff5f5;
        }
        .opt.ko .opt-l {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }
        .opt.locked {
            cursor: default;
        }
        .expl {
            display: none;
            margin-top: .875rem;
            padding: 13px 15px;
            border-radius: var(--rs);
            font-size: 13px;
            line-height: 1.6;
        }
        .expl.show {
            display: block;
        }
        .expl.ok {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }
        .expl.ko {
            background: #fff5f5;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .quiz-nav {
            max-width: 860px;
            margin: 0 auto;
            display: flex;
            gap: 10px;
        }
    </style>
@endpush

@section('content')
    @php
        $levelLabels = [
            'easy' => 'Licence · Fondamentaux',
            'medium' => 'Intermédiaire',
            'hard' => 'Master · Avancé',
        ];
        $letters = ['A', 'B', 'C', 'D'];
        $isTrainMode = $session->mode === 'train';
        $hasAnswered = isset($existingAnswer);
    @endphp

    <div class="quiz-hdr">
        <span class="qh-counter" id="qh-ctr">{{ $progress['current'] }}/{{ $progress['total'] }}</span>
        <div class="qh-prog">
            <div class="qh-fill" id="qh-fill" style="width: {{ $progress['percentage'] }}%"></div>
        </div>
        <div class="qh-timer" id="qh-timer" data-duration="{{ $session->duration_seconds }}" data-start="{{ $session->started_at->timestamp }}">
            ⏱ --
        </div>
        <span class="qh-score" id="qh-score" style="font-size: 12px; color: var(--text3); font-weight: 600; min-width: 55px; text-align: right;">
            {{ $progress['answered'] }}/{{ $progress['total'] }}
        </span>
    </div>

    <div class="q-wrap">
        <div class="q-card" id="question-card" data-question-id="{{ $question->id }}">
            <div>
                <span class="q-topic-tag" style="background: {{ $question->topic->color }}15; color: {{ $question->topic->color }}; border: 1px solid {{ $question->topic->color }}30;">
                    {{ $question->topic->icon }} {{ $question->topic->label }}
                </span>
                <span class="q-lvl lvl-{{ $question->level }}">
                    {{ $levelLabels[$question->level] }}
                </span>
            </div>

            @if($question->code_snippet)
                <div class="q-code">{{ $question->code_snippet }}</div>
            @endif

            <div class="q-text">Q{{ $progress['current'] }}. {{ $question->question_text }}</div>

            <div class="opts" id="options-container">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $hasAnswered && $existingAnswer['chosen'] == $option->option_index;
                        $isCorrect = $option->option_index == $question->correct_option_index;
                        $showResult = $hasAnswered && $isTrainMode;

                        $optClass = 'opt';
                        if ($showResult) {
                            $optClass .= ' locked';
                            if ($isCorrect) $optClass .= ' ok';
                            elseif ($isSelected && !$isCorrect) $optClass .= ' ko';
                        } elseif ($isSelected) {
                            $optClass .= ' sel';
                        }
                    @endphp

                    <div class="{{ $optClass }}"
                         data-option-index="{{ $option->option_index }}"
                         @if(!$showResult) onclick="selectOption(this, {{ $option->option_index }})" @endif>
                        <div class="opt-l">{{ $letters[$option->option_index] }}</div>
                        <div class="opt-t">{{ $option->option_text }}</div>
                    </div>
                @endforeach
            </div>

            @if($hasAnswered && $isTrainMode)
                <div class="expl {{ $existingAnswer['is_correct'] ? 'ok' : 'ko' }} show">
                    <strong>{{ $existingAnswer['is_correct'] ? '✓ Bonne réponse !' : '✗ Incorrect.' }}</strong>
                    {{ $question->explanation }}
                </div>
            @endif

            <div id="explanation-container" style="display: none;"></div>
        </div>

        <div class="quiz-nav">
            @if($progress['current'] > 1)
                <form action="{{ route('quiz.previous', $session) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">← Précédent</button>
                </form>
            @endif

            @if($progress['current'] < $progress['total'])
                <form action="{{ route('quiz.next', $session) }}" method="POST" id="next-form" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary" id="next-btn">Suivant →</button>
                </form>
            @else
                <form action="{{ route('quiz.finish', $session) }}" method="POST" id="finish-form" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary" id="finish-btn">Terminer →</button>
                </form>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const sessionId = {{ $session->id }};
        const isTrainMode = {{ $isTrainMode ? 'true' : 'false' }};
        const totalQuestions = {{ $progress['total'] }};
        let currentQuestion = {{ $progress['current'] }};
        let answered = {{ $hasAnswered ? 'true' : 'false' }};
        let selectedOption = {{ $hasAnswered ? $existingAnswer['chosen'] : 'null' }};

        // Timer
        const duration = {{ $session->duration_seconds }};
        const startTime = {{ $session->started_at->timestamp }};
        let timeLeft = duration > 0 ? Math.max(0, duration - Math.floor((Date.now() / 1000) - startTime)) : -1;

        function updateTimer() {
            const timerEl = document.getElementById('qh-timer');

            if (duration === 0) {
                timerEl.textContent = '∞';
                return;
            }

            if (timeLeft <= 0) {
                timerEl.textContent = '⏱ 0:00';
                timerEl.classList.add('warn');
                document.getElementById('finish-form')?.submit();
                return;
            }

            const hours = Math.floor(timeLeft / 3600);
            const minutes = Math.floor((timeLeft % 3600) / 60);
            const seconds = timeLeft % 60;

            if (hours > 0) {
                timerEl.textContent = `⏱ ${hours}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            } else {
                timerEl.textContent = `⏱ ${minutes}:${String(seconds).padStart(2, '0')}`;
            }

            if (timeLeft < 300) {
                timerEl.classList.add('warn');
            }

            timeLeft--;
        }

        if (duration > 0) {
            setInterval(updateTimer, 1000);
            updateTimer();
        } else {
            document.getElementById('qh-timer').textContent = '∞';
        }

        // Gestion des réponses
        async function selectOption(element, optionIndex) {
            if (answered && isTrainMode) return;

            // Retirer la sélection précédente
            document.querySelectorAll('.opt').forEach(opt => {
                opt.classList.remove('sel');
            });

            // Sélectionner la nouvelle option
            element.classList.add('sel');
            selectedOption = optionIndex;

            // Envoyer la réponse
            const response = await fetch(`{{ route('quiz.answer', $session) }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ option_index: optionIndex })
            });

            const data = await response.json();
            answered = true;

            if (isTrainMode) {
                // Afficher le résultat
                document.querySelectorAll('.opt').forEach((opt, idx) => {
                    opt.classList.add('locked');
                    opt.style.cursor = 'default';
                    opt.onclick = null;

                    if (idx === data.correct_index) {
                        opt.classList.add('ok');
                    } else if (idx === optionIndex && !data.is_correct) {
                        opt.classList.add('ko');
                    }
                });

                // Afficher l'explication
                const explContainer = document.getElementById('explanation-container');
                explContainer.className = `expl ${data.is_correct ? 'ok' : 'ko'} show`;
                explContainer.innerHTML = `<strong>${data.is_correct ? '✓ Bonne réponse !' : '✗ Incorrect.'}</strong> ${data.explanation || ''}`;
                explContainer.style.display = 'block';

                // Mettre à jour le score
                updateScore();
            }

            // En mode examen, on passe automatiquement à la question suivante
            if (!isTrainMode) {
                if (currentQuestion < totalQuestions) {
                    document.getElementById('next-form').submit();
                } else {
                    document.getElementById('finish-form').submit();
                }
            }
        }

        function updateScore() {
            fetch(`{{ route('quiz.progress', $session) }}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('qh-score').textContent = `${data.answered}/${totalQuestions}`;
                });
        }

        // Empêcher de quitter la page accidentellement
        window.addEventListener('beforeunload', function(e) {
            if (!answered && currentQuestion < totalQuestions) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    </script>
@endpush
