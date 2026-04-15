<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    /**
     * Affiche les performances globales
     */
    public function index(Request $request)
    {
        $students = User::where('role', 'student')->where('active', true);

        // Statistiques globales
        $stats = [
            'total_students' => $students->count(),
            'total_sessions' => QuizSession::count(),
            'average_grade' => round(QuizSession::avg('grade') ?? 0, 1),
            'pass_rate' => $this->calculatePassRate(),
            'bachelor_count' => User::where('niveau', 'bachelor')->count(),
            'master_count' => User::where('niveau', 'master')->count(),
            'total_xp' => QuizSession::sum('xp_earned'),
        ];

        // Classement général
        $ranking = $this->getRanking();

        // Performances par thème
        $topicPerformance = $this->getTopicPerformance();

        // Stats Bachelor vs Master
        $bachelorStats = $this->getNiveauStats('bachelor');
        $masterStats = $this->getNiveauStats('master');

        // Tableau détaillé des étudiants
        $studentDetails = $this->getStudentDetails();

        return view('admin.perf.index', compact(
            'stats',
            'ranking',
            'topicPerformance',
            'bachelorStats',
            'masterStats',
            'studentDetails'
        ));
    }

    /**
     * Calcule le taux de réussite global
     */
    private function calculatePassRate(): float
    {
        $total = QuizSession::count();
        if ($total === 0) return 0;

        $passed = QuizSession::where('passed', true)->count();
        return round(($passed / $total) * 100, 1);
    }

    /**
     * Récupère le classement des étudiants
     */
    private function getRanking(): array
    {
        return User::where('role', 'student')
            ->where('active', true)
            ->withCount('quizSessions')
            ->withAvg('quizSessions', 'grade')
            ->whereHas('quizSessions')  // ✅ Correction : compatible PostgreSQL
            ->orderByDesc('quiz_sessions_avg_grade')
            ->limit(20)
            ->get()
            ->map(function ($user, $index) {
                return [
                    'rank' => $index + 1,
                    'user' => $user,
                    'avg_grade' => round($user->quiz_sessions_avg_grade ?? 0, 1),
                    'sessions_count' => $user->quiz_sessions_count,
                ];
            })
            ->toArray();
    }

    /**
     * Récupère les performances par thème
     */
    private function getTopicPerformance(): array
    {
        $topics = Topic::active()->ordered()->get();
        $performance = [];

        foreach ($topics as $topic) {
            $sessionTopics = $topic->sessionTopics()->with('quizSession')->get();

            $totalQuestions = $sessionTopics->sum('question_count');
            $correctAnswers = $sessionTopics->sum('correct_count');

            $performance[] = [
                'topic' => $topic,
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctAnswers,
                'success_rate' => $totalQuestions > 0
                    ? round(($correctAnswers / $totalQuestions) * 100)
                    : 0,
                'sessions_count' => $sessionTopics->count(),
            ];
        }

        usort($performance, fn($a, $b) => $a['success_rate'] <=> $b['success_rate']);
        return $performance;
    }

    /**
     * Récupère les statistiques par niveau (Bachelor/Master)
     */
    private function getNiveauStats(string $niveau): array
    {
        $userIds = User::where('niveau', $niveau)->pluck('id');
        $sessions = QuizSession::whereIn('user_id', $userIds)->get();

        $totalSessions = $sessions->count();
        $passedSessions = $sessions->where('passed', true)->count();

        return [
            'student_count' => $userIds->count(),
            'total_sessions' => $totalSessions,
            'passed_sessions' => $passedSessions,
            'pass_rate' => $totalSessions > 0 ? round(($passedSessions / $totalSessions) * 100) : 0,
            'average_grade' => round($sessions->avg('grade') ?? 0, 1),
            'total_xp' => $sessions->sum('xp_earned'),
        ];
    }

    /**
     * Récupère le détail par étudiant
     */
    private function getStudentDetails(): array
    {
        return User::where('role', 'student')
            ->where('active', true)
            ->withCount('quizSessions')
            ->withAvg('quizSessions', 'grade')
            ->withMax('quizSessions', 'grade')
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get()
            ->map(function ($user) {
                $passedCount = $user->quizSessions()->where('passed', true)->count();
                $totalCount = $user->quiz_sessions_count;

                return [
                    'user' => $user,
                    'sessions_count' => $totalCount,
                    'passed_count' => $passedCount,
                    'failed_count' => $totalCount - $passedCount,
                    'pass_rate' => $totalCount > 0 ? round(($passedCount / $totalCount) * 100) : 0,
                    'average_grade' => round($user->quiz_sessions_avg_grade ?? 0, 1),
                    'best_grade' => $user->quiz_sessions_max_grade ?? 0,
                ];
            })
            ->toArray();
    }
}
