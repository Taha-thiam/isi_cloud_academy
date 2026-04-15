<?php

namespace App\Http\Controllers;

use App\Models\QuizSession;
use App\Models\Topic;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord de l'étudiant connecté
     */
    public function index()
    {
        $user = Auth::user();

        $sessions = $user->quizSessions()
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_sessions' => $sessions->count(),
            'average_grade' => $sessions->avg('grade') ?? 0,
            'best_grade' => $sessions->max('grade') ?? 0,
            'total_questions' => $sessions->sum('question_count'),
            'total_correct' => $sessions->sum('correct_count'),
            'success_rate' => $sessions->count() > 0
                ? round(($sessions->where('passed', true)->count() / $sessions->count()) * 100)
                : 0,
        ];

        // Progression par thème (agrégation des session_topics)
        $topicProgress = $this->calculateTopicProgress($sessions);

        // Dernières sessions (5 max)
        $recentSessions = $sessions->take(5);

        return view('dashboard.index', compact('user', 'stats', 'topicProgress', 'recentSessions'));
    }

    /**
     * Calcule la progression par thème à partir des sessions
     */
    private function calculateTopicProgress($sessions): array
    {
        $topicStats = [];

        foreach ($sessions as $session) {
            foreach ($session->sessionTopics as $sessionTopic) {
                $topicId = $sessionTopic->topic_id;

                if (!isset($topicStats[$topicId])) {
                    $topicStats[$topicId] = [
                        'topic' => $sessionTopic->topic,
                        'total_questions' => 0,
                        'correct_answers' => 0,
                    ];
                }

                $topicStats[$topicId]['total_questions'] += $sessionTopic->question_count;
                $topicStats[$topicId]['correct_answers'] += $sessionTopic->correct_count;
            }
        }

        // Calcul des pourcentages
        foreach ($topicStats as &$stat) {
            $stat['success_rate'] = $stat['total_questions'] > 0
                ? round(($stat['correct_answers'] / $stat['total_questions']) * 100)
                : 0;
        }

        // Trier par taux de réussite croissant
        usort($topicStats, fn($a, $b) => $a['success_rate'] <=> $b['success_rate']);

        return $topicStats;
    }
}
