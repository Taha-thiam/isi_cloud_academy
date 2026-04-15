@extends('layouts.app')

@section('title', 'Détail de la session')

@push('styles')
    <style>
        .session-header {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow);
        }
        .question-review {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            padding: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: var(--shadow);
        }
        .question-review.correct {
            border-left: 4px solid var(--green);
        }
        .question-review.incorrect {
            border-left: 4px solid var(--red);
        }
        .review-opt {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 12px;
            margin-bottom: 5px;
            border-radius: var(--rs);
            background: var(--bg3);
        }
        .review-opt.chosen {
            background: #eef1fb;
            border: 1.5px solid #1e40af;
        }
        .review-opt.correct-answer {
            background: #f0fdf4;
            border: 1.5px solid #16a34a;
        }
        .opt-marker {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            background: #fff;
            border: 1.5px solid var(--border2);
        }
        .chosen .opt-marker {
            background: #1e40af;
            border-color: #1e40af;
            color: #fff;
        }
        .correct-answer .opt-marker {
            background: #16a34a;
            border-color: #16a34a;
            color: #fff;
        }
    </style>
@endpush

@section('content')
    @php
        $gradeColor = $session->grade >= 14 ? 'var(--green)' : ($session->grade >= 10 ? 'var(--amber)' : 'var(--red)');
        $letters = ['A', 'B', 'C', 'D'];
    @endphp

    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
        <a href="{{ route('history.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
        <h1 class="sec-title" style="margin: 0;">Session du {{ $session->created_at->format('d/m/Y H:i') }}</h1>
    </div>

    <div class="session-header">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
            <div>
                <div style="font-size: 11px; color: var(--text3); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 4px;">Mode</div>
                <div style="font-size: 15px; font-weight: 600;">{{ $session->is_exam ? '📝 Examen' : '🏋️ Entraînement' }}</div>
            </div>
            <div>
                <div style="font-size: 11px; color: var(--text3); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 4px;">Note</div>
                <div style="font-size: 24px; font-weight: 800; color: {{ $gradeColor }};">{{ $session->grade }}/20</div>
            </div>
            <div>
                <div style="font-size: 11px; color: var(--text3); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 4px;">Score</div>
                <div style="font-size: 15px; font-weight: 600;">{{ $session->correct_count }}/{{ $session->question_count }} correctes</div>
            </div>
            <div>
                <div style="font-size: 11px; color: var(--text3); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 4px;">XP gagnés</div>
                <div style="font-size: 15px; font-weight: 600; color: var(--uahb);">+{{ $session->xp_earned }} XP</div>
            </div>
        </div>
    </div>

    <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 1rem;">Réponses détaillées</h2>

    @foreach($session->sessionAnswers as $answer)
        @php
            $question = $answer->question;
            $isCorrect = $answer->is_correct;
        @endphp

        <div class="question-review {{ $isCorrect ? 'correct' : 'incorrect' }}">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
                <span style="font-weight: 700; font-size: 14px;">Question {{ $answer->position + 1 }}</span>
                <span class="q-topic-tag" style="background: {{ $question->topic->color }}15; color: {{ $question->topic->color }}; border: 1px solid {{ $question->topic->color }}30; margin: 0;">
                    {{ $question->topic->icon }} {{ $question->topic->label }}
                </span>
                <span style="margin-left: auto;">
                    @if($isCorrect)
                        <span style="color: var(--green); font-weight: 600;">✓ Correct</span>
                    @else
                        <span style="color: var(--red); font-weight: 600;">✗ Incorrect</span>
                    @endif
                </span>
            </div>

            <div style="font-weight: 600; margin-bottom: 1rem;">{{ $question->question_text }}</div>

            @if($question->code_snippet)
                <pre style="font-family: 'JetBrains Mono', monospace; font-size: 12px; background: #0f172a; color: #94a3b8; padding: 12px; border-radius: var(--rs); margin-bottom: 1rem; overflow-x: auto;">{{ $question->code_snippet }}</pre>
            @endif

            <div style="margin-bottom: 1rem;">
                @foreach($question->options as $option)
                    @php
                        $isChosen = $answer->chosen_option_index === $option->option_index;
                        $isCorrectOpt = $option->option_index === $question->correct_option_index;
                        $optClass = 'review-opt';
                        if ($isChosen) $optClass .= ' chosen';
                        if ($isCorrectOpt) $optClass .= ' correct-answer';
                    @endphp

                    <div class="{{ $optClass }}">
                        <div class="opt-marker">{{ $letters[$option->option_index] }}</div>
                        <div style="flex: 1;">{{ $option->option_text }}</div>
                        <div>
                            @if($isChosen && $isCorrectOpt)
                                <span style="color: var(--green);">✓ Votre réponse (correct)</span>
                            @elseif($isChosen && !$isCorrectOpt)
                                <span style="color: var(--red);">✗ Votre réponse</span>
                            @elseif(!$isChosen && $isCorrectOpt)
                                <span style="color: var(--green);">✓ Bonne réponse</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($question->explanation)
                <div style="background: var(--bg3); border-radius: var(--rs); padding: 12px; font-size: 13px; color: var(--text2);">
                    <strong>Explication :</strong> {{ $question->explanation }}
                </div>
            @endif
        </div>
    @endforeach

    <div style="display: flex; gap: 10px; margin-top: 1.5rem;">
        <a href="{{ route('quiz.result', $session) }}" class="btn btn-secondary">📊 Voir le résumé</a>
        <a href="{{ route('quiz.setup') }}" class="btn btn-primary">🔄 Nouveau quiz</a>
    </div>
@endsection
