<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuizSession;
use App\Models\SessionAnswer;
use App\Models\SessionTopic;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * Affiche la page de configuration du quiz
     */
    public function setup()
    {
        $topics = Topic::active()->ordered()->get();

        return view('quiz.setup', compact('topics'));
    }

    /**
     * Démarre une nouvelle session de quiz
     */
    public function start(Request $request)
    {
        $validated = $request->validate([
            'topics' => ['required', 'array', 'min:1'],
            'topics.*' => ['exists:topics,id'],
            'question_count' => ['required', 'integer', 'in:10,20,30,40'],
            'duration' => ['required', 'integer', 'in:900,1800,3600,7200,0'],
            'mode' => ['required', 'in:train,exam'],
            'level' => ['required', 'in:all,easy,medium,hard'],
            'order' => ['required', 'in:random,topic'],
        ]);

        // Sélection des questions
        $query = Question::active()
            ->whereIn('topic_id', $validated['topics']);

        if ($validated['level'] !== 'all') {
            $query->where('level', $validated['level']);
        }

        $questions = $query->with(['topic', 'options'])->get();

        if ($questions->count() < $validated['question_count']) {
            return back()->with('error', 'Pas assez de questions disponibles pour ces critères.');
        }

        // Sélection et tri
        if ($validated['order'] === 'random') {
            $selectedQuestions = $questions->random($validated['question_count']);
        } else {
            $selectedQuestions = $questions->sortBy('topic_id')->take($validated['question_count']);
        }

        // Création de la session
        $session = QuizSession::create([
            'user_id' => Auth::id(),
            'mode' => $validated['mode'],
            'level_filter' => $validated['level'],
            'question_count' => $validated['question_count'],
            'correct_count' => 0,
            'grade' => 0,
            'duration_seconds' => $validated['duration'],
            'xp_earned' => 0,
            'passed' => false,
            'started_at' => now(),
        ]);

        // Attacher les thèmes (session_topics)
        $topicCounts = [];
        $topicPositions = [];
        $position = 0;

        foreach ($selectedQuestions as $question) {
            $topicId = $question->topic_id;
            $topicCounts[$topicId] = ($topicCounts[$topicId] ?? 0) + 1;

            // Stocker l'ordre des questions pour la session
            $topicPositions[] = [
                'question_id' => $question->id,
                'position' => $position++,
                'correct_option_index' => $question->correct_option_index,
            ];
        }

        foreach ($topicCounts as $topicId => $count) {
            SessionTopic::create([
                'quiz_session_id' => $session->id,
                'topic_id' => $topicId,
                'question_count' => $count,
                'correct_count' => 0,
                'success_rate' => 0,
            ]);
        }

        // Stocker les questions en session
        session(['quiz_' . $session->id => [
            'session_id' => $session->id,
            'questions' => $topicPositions,
            'current_index' => 0,
            'answers' => [],
            'mode' => $validated['mode'],
            'duration' => $validated['duration'],
            'start_time' => now(),
        ]]);

        return redirect()->route('quiz.play', $session);
    }

    /**
     * Affiche la page de jeu du quiz
     */
    public function play(QuizSession $session)
    {
        // Vérifier que la session appartient à l'utilisateur
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        // Vérifier que la session n'est pas déjà terminée
        if ($session->finished_at) {
            return redirect()->route('quiz.result', $session);
        }

        $quizData = session('quiz_' . $session->id);

        if (!$quizData) {
            // Reconstruire les données si perdues (refresh)
            return $this->rebuildQuizData($session);
        }

        $currentIndex = $quizData['current_index'];
        $questions = $quizData['questions'];

        if ($currentIndex >= count($questions)) {
            return redirect()->route('quiz.finish', $session);
        }

        $currentQuestionData = $questions[$currentIndex];
        $question = Question::with(['topic', 'options'])->find($currentQuestionData['question_id']);

        $progress = [
            'current' => $currentIndex + 1,
            'total' => count($questions),
            'percentage' => round((($currentIndex + 1) / count($questions)) * 100),
            'answered' => count($quizData['answers']),
        ];

        $existingAnswer = $quizData['answers'][$currentIndex] ?? null;

        return view('quiz.play', compact('session', 'question', 'progress', 'existingAnswer'));
    }

    /**
     * Soumet une réponse pour la question courante
     */
    public function answer(Request $request, QuizSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'option_index' => ['required', 'integer', 'min:0', 'max:3'],
        ]);

        $quizData = session('quiz_' . $session->id);
        $currentIndex = $quizData['current_index'];
        $questionData = $quizData['questions'][$currentIndex];

        $isCorrect = ($validated['option_index'] === $questionData['correct_option_index']);

        // Enregistrer la réponse
        $quizData['answers'][$currentIndex] = [
            'chosen' => $validated['option_index'],
            'is_correct' => $isCorrect,
        ];

        // Sauvegarder en base si mode entraînement (immédiat) ou attendre la fin pour examen
        if ($quizData['mode'] === 'train') {
            $this->saveAnswer($session->id, $questionData['question_id'], $questionData['position'], [
                'chosen' => $validated['option_index'],
                'correct' => $questionData['correct_option_index'],
                'is_correct' => $isCorrect,
            ]);
        }

        session(['quiz_' . $session->id => $quizData]);

        if ($quizData['mode'] === 'train') {
            return response()->json([
                'is_correct' => $isCorrect,
                'correct_index' => $questionData['correct_option_index'],
                'explanation' => Question::find($questionData['question_id'])->explanation,
            ]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Passe à la question suivante
     */
    public function next(Request $request, QuizSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $quizData = session('quiz_' . $session->id);
        $quizData['current_index']++;

        session(['quiz_' . $session->id => $quizData]);

        if ($quizData['current_index'] >= count($quizData['questions'])) {
            return redirect()->route('quiz.finish', $session);
        }

        return redirect()->route('quiz.play', $session);
    }

    /**
     * Passe à la question précédente
     */
    public function previous(Request $request, QuizSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $quizData = session('quiz_' . $session->id);
        $quizData['current_index'] = max(0, $quizData['current_index'] - 1);

        session(['quiz_' . $session->id => $quizData]);

        return redirect()->route('quiz.play', $session);
    }

    /**
     * Termine le quiz et calcule les résultats
     */
    public function finish(QuizSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $quizData = session('quiz_' . $session->id);

        if (!$quizData) {
            return redirect()->route('dashboard');
        }

        // Sauvegarder toutes les réponses si mode examen
        if ($quizData['mode'] === 'exam') {
            foreach ($quizData['answers'] as $index => $answer) {
                $questionData = $quizData['questions'][$index];
                $this->saveAnswer($session->id, $questionData['question_id'], $questionData['position'], [
                    'chosen' => $answer['chosen'],
                    'correct' => $questionData['correct_option_index'],
                    'is_correct' => $answer['is_correct'],
                ]);
            }
        }

        // Calculer les statistiques
        $correctCount = collect($quizData['answers'])->where('is_correct', true)->count();
        $totalQuestions = count($quizData['questions']);
        $grade = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 20, 1) : 0;
        $passed = $grade >= 10;
        $mention = QuizSession::calculateMention($grade);
        $xpEarned = QuizSession::calculateXp($correctCount, $grade);

        // ✅ CORRECTION : Durée positive garantie
        $startTime = $session->started_at ?? now()->subSeconds(1);
        $durationSeconds = abs(now()->diffInSeconds($startTime));

        // Limiter à une durée maximale raisonnable (4 heures = 14400 secondes)
        $durationSeconds = min($durationSeconds, 14400);

        $durationFormatted = QuizSession::formatDuration($durationSeconds);

        // Mettre à jour la session
        $session->update([
            'correct_count' => $correctCount,
            'grade' => $grade,
            'duration_seconds' => (int) $durationSeconds,  // ✅ Cast en entier
            'duration_formatted' => $durationFormatted,
            'xp_earned' => $xpEarned,
            'mention' => $mention,
            'passed' => $passed,
            'finished_at' => now(),
        ]);

        // Mettre à jour les session_topics
        $topicCorrect = [];
        foreach ($quizData['questions'] as $index => $qData) {
            $question = Question::find($qData['question_id']);
            if (!$question) continue;

            $topicId = $question->topic_id;
            if (!isset($topicCorrect[$topicId])) {
                $topicCorrect[$topicId] = ['correct' => 0];
            }
            if (isset($quizData['answers'][$index]) && $quizData['answers'][$index]['is_correct']) {
                $topicCorrect[$topicId]['correct']++;
            }
        }

        foreach ($session->sessionTopics as $sessionTopic) {
            $correct = $topicCorrect[$sessionTopic->topic_id]['correct'] ?? 0;
            $successRate = $sessionTopic->question_count > 0
                ? (int) round(($correct / $sessionTopic->question_count) * 100)
                : 0;

            $sessionTopic->update([
                'correct_count' => $correct,
                'success_rate' => $successRate,
            ]);
        }

        // Ajouter les XP à l'utilisateur
        Auth::user()->addXp($xpEarned);

        // Nettoyer la session
        session()->forget('quiz_' . $session->id);

        return redirect()->route('quiz.result', $session);
    }
    /**
     * Affiche les résultats d'un quiz terminé
     */
    public function result(QuizSession $session)
    {
        if ($session->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $session->load(['sessionTopics.topic', 'user']);

        return view('quiz.result', compact('session'));
    }

    /**
     * Sauvegarde une réponse en base de données
     */
    private function saveAnswer($sessionId, $questionId, $position, $answerData): void
    {
        SessionAnswer::updateOrCreate(
            [
                'quiz_session_id' => $sessionId,
                'question_id' => $questionId,
            ],
            [
                'chosen_option_index' => $answerData['chosen'],
                'correct_option_index' => $answerData['correct'],
                'is_correct' => $answerData['is_correct'],
                'position' => $position,
            ]
        );
    }

    /**
     * Reconstruit les données du quiz après un refresh
     */
    private function rebuildQuizData(QuizSession $session)
    {
        $answers = SessionAnswer::where('quiz_session_id', $session->id)
            ->orderBy('position')
            ->get();

        $questions = $answers->map(function ($answer) {
            return [
                'question_id' => $answer->question_id,
                'position' => $answer->position,
                'correct_option_index' => $answer->correct_option_index,
            ];
        })->toArray();

        $existingAnswers = [];
        foreach ($answers as $index => $answer) {
            if ($answer->chosen_option_index !== null) {
                $existingAnswers[$index] = [
                    'chosen' => $answer->chosen_option_index,
                    'is_correct' => $answer->is_correct,
                ];
            }
        }

        $quizData = [
            'session_id' => $session->id,
            'questions' => $questions,
            'current_index' => count($existingAnswers),
            'answers' => $existingAnswers,
            'mode' => $session->mode,
            'duration' => $session->duration_seconds,
            'start_time' => $session->started_at,
        ];

        session(['quiz_' . $session->id => $quizData]);

        return redirect()->route('quiz.play', $session);
    }
    /**
     * Compte le nombre de questions disponibles (AJAX)
     */
    public function count(Request $request)
    {
        $topics = $request->input('topics', []);
        $level = $request->input('level', 'all');

        $query = Question::active()->whereIn('topic_id', $topics);

        if ($level !== 'all') {
            $query->where('level', $level);
        }

        $available = $query->count();

        return response()->json(['available' => $available]);
    }

    /**
     * Retourne la progression de la session (AJAX)
     */
    public function progress(QuizSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $quizData = session('quiz_' . $session->id);

        return response()->json([
            'answered' => count($quizData['answers'] ?? []),
            'total' => $session->question_count,
        ]);
    }
}
