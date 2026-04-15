<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use App\Models\Topic;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    /**
     * Affiche toutes les sessions avec filtres
     */
    public function index(Request $request)
    {
        $query = QuizSession::with(['user', 'sessionTopics.topic'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%")
                    ->orWhere('login', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('niveau')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('niveau', $request->niveau);
            });
        }

        if ($request->filled('mode')) {
            $query->where('mode', $request->mode);
        }

        if ($request->filled('status')) {
            if ($request->status === 'passed') {
                $query->where('passed', true);
            } elseif ($request->status === 'failed') {
                $query->where('passed', false);
            }
        }

        if ($request->filled('topic')) {
            $query->whereHas('sessionTopics', function ($q) use ($request) {
                $q->where('topic_id', $request->topic);
            });
        }

        $sessions = $query->paginate(30);

        $topics = Topic::active()->ordered()->get();

        $stats = [
            'total' => QuizSession::count(),
            'today' => QuizSession::whereDate('created_at', today())->count(),
            'week' => QuizSession::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'month' => QuizSession::whereMonth('created_at', now()->month)->count(),
            'passed' => QuizSession::where('passed', true)->count(),
            'failed' => QuizSession::where('passed', false)->count(),
            'train' => QuizSession::where('mode', 'train')->count(),
            'exam' => QuizSession::where('mode', 'exam')->count(),
        ];

        return view('admin.sessions.index', compact('sessions', 'topics', 'stats'));
    }
    /**
     * Affiche le détail d'une session
     */
    public function show(QuizSession $session)
    {
        $session->load([
            'user',
            'sessionTopics.topic',
            'sessionAnswers' => function ($query) {
                $query->orderBy('position');
            },
            'sessionAnswers.question' => function ($query) {
                $query->with(['topic', 'options']);
            }
        ]);

        return view('admin.sessions.show', compact('session'));
    }

    /**
     * Supprime une session
     */
    public function destroy(QuizSession $session)
    {
        $session->delete();

        return redirect()
            ->route('admin.sessions.index')
            ->with('success', 'Session supprimée avec succès.');
    }

    /**
     * Export des sessions (CSV)
     */
    public function export(Request $request)
    {
        $query = QuizSession::with('user');

        // Appliquer les mêmes filtres que index()
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('firstname', 'ILIKE', "%{$search}%")
                    ->orWhere('lastname', 'ILIKE', "%{$search}%");
            });
        }

        $sessions = $query->orderBy('created_at', 'desc')->get();

        $filename = 'sessions_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($sessions) {
            $file = fopen('php://output', 'w');

            // En-têtes
            fputcsv($file, [
                'ID', 'Étudiant', 'Login', 'Niveau', 'Classe',
                'Mode', 'Questions', 'Correctes', 'Note', 'Mention',
                'Statut', 'Durée', 'XP', 'Date'
            ]);

            // Données
            foreach ($sessions as $session) {
                fputcsv($file, [
                    $session->id,
                    $session->user->full_name,
                    $session->user->login,
                    $session->user->niveau,
                    $session->user->classe,
                    $session->mode === 'train' ? 'Entraînement' : 'Examen',
                    $session->question_count,
                    $session->correct_count,
                    $session->grade . '/20',
                    $session->mention,
                    $session->passed ? 'Réussi' : 'Échoué',
                    $session->duration_formatted,
                    $session->xp_earned,
                    $session->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
