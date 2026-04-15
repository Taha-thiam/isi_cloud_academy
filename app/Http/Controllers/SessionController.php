<?php

namespace App\Http\Controllers;

use App\Models\QuizSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    /**
     * Affiche l'historique des sessions de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->quizSessions()
            ->with(['sessionTopics.topic'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->has('mode') && in_array($request->mode, ['train', 'exam'])) {
            $query->where('mode', $request->mode);
        }

        if ($request->has('status')) {
            if ($request->status === 'passed') {
                $query->where('passed', true);
            } elseif ($request->status === 'failed') {
                $query->where('passed', false);
            }
        }

        $sessions = $query->paginate(20);

        $stats = [
            'total' => $user->quizSessions()->count(),
            'passed' => $user->quizSessions()->where('passed', true)->count(),
            'failed' => $user->quizSessions()->where('passed', false)->count(),
            'average' => $user->quizSessions()->avg('grade') ?? 0,
            'total_xp' => $user->quizSessions()->sum('xp_earned'),
        ];

        return view('history.index', compact('sessions', 'stats'));
    }

    /**
     * Affiche le détail d'une session spécifique
     */
    public function show(QuizSession $session)
    {
        // Vérifier que la session appartient à l'utilisateur (sauf admin)
        if ($session->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $session->load([
            'sessionTopics.topic',
            'sessionAnswers' => function ($query) {
                $query->orderBy('position');
            },
            'sessionAnswers.question' => function ($query) {
                $query->with(['topic', 'options']);
            }
        ]);

        return view('history.show', compact('session'));
    }
}
