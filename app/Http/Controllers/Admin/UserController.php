<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Affiche la liste des étudiants
     */
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin')
            ->withCount('quizSessions')
            ->withAvg('quizSessions', 'grade')
            ->withSum('quizSessions', 'xp_earned');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%")
                    ->orWhere('login', 'LIKE', "%{$search}%")
                    ->orWhere('classe', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->filled('classe')) {
            $query->where('classe', $request->classe);
        }

        if ($request->filled('active')) {
            $query->where('active', filter_var($request->active, FILTER_VALIDATE_BOOLEAN));
        }

        $users = $query->orderBy('lastname')
            ->orderBy('firstname')
            ->paginate(20);

        $classes = User::distinct()->pluck('classe')->filter()->values();

        $stats = [
            'total' => User::where('role', 'student')->count(),
            'active' => User::where('role', 'student')->where('active', true)->count(),
            'bachelor' => User::where('niveau', 'bachelor')->count(),
            'master' => User::where('niveau', 'master')->count(),
        ];

        return view('admin.users.index', compact('users', 'classes', 'stats'));
    }
    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $classes = User::distinct()->pluck('classe')->filter()->values();
        return view('admin.users.create', compact('classes'));
    }

    /**
     * Enregistre un nouvel étudiant
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'login' => ['required', 'string', 'max:100', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'niveau' => ['required', Rule::in(['bachelor', 'master'])],
            'classe' => ['nullable', 'string', 'max:150'],
            'role' => ['required', Rule::in(['student', 'admin'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['active'] = true;
        $validated['xp'] = 0;
        $validated['level'] = 1;

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Étudiant créé avec succès.');
    }

    /**
     * Affiche le profil détaillé d'un étudiant
     */
    public function show(User $user)
    {
        $sessions = $user->quizSessions()
            ->with(['sessionTopics.topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_sessions' => $sessions->count(),
            'passed_sessions' => $sessions->where('passed', true)->count(),
            'average_grade' => round($sessions->avg('grade') ?? 0, 1),
            'best_grade' => $sessions->max('grade') ?? 0,
            'total_xp' => $sessions->sum('xp_earned'),
            'total_questions' => $sessions->sum('question_count'),
            'total_correct' => $sessions->sum('correct_count'),
        ];

        $topicProgress = $this->calculateUserTopicProgress($sessions);
        $recentSessions = $sessions->take(10);

        return view('admin.users.show', compact('user', 'stats', 'topicProgress', 'recentSessions'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(User $user)
    {
        $classes = User::distinct()->pluck('classe')->filter()->values();
        return view('admin.users.edit', compact('user', 'classes'));
    }

    /**
     * Met à jour un étudiant
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'login' => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'niveau' => ['required', Rule::in(['bachelor', 'master', 'admin'])],
            'classe' => ['nullable', 'string', 'max:150'],
            'role' => ['required', Rule::in(['student', 'admin'])],
            'active' => ['boolean'],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Étudiant mis à jour avec succès.');
    }

    /**
     * Active/désactive un étudiant
     */
    public function toggleActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->active = !$user->active;
        $user->save();

        $status = $user->active ? 'activé' : 'désactivé';
        return back()->with('success', "Compte {$status} avec succès.");
    }

    /**
     * Supprime un étudiant
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($user->quizSessions()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un étudiant qui a des sessions de quiz.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Étudiant supprimé avec succès.');
    }

    /**
     * Calcule la progression par thème d'un utilisateur
     */
    private function calculateUserTopicProgress($sessions): array
    {
        $topicStats = [];

        foreach ($sessions as $session) {
            foreach ($session->sessionTopics as $sessionTopic) {
                $topicId = $sessionTopic->topic_id;

                if (!isset($topicStats[$topicId])) {
                    $topicStats[$topicId] = [
                        'topic' => $sessionTopic->topic,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }

                $topicStats[$topicId]['total'] += $sessionTopic->question_count;
                $topicStats[$topicId]['correct'] += $sessionTopic->correct_count;
            }
        }

        foreach ($topicStats as &$stat) {
            $stat['rate'] = $stat['total'] > 0
                ? round(($stat['correct'] / $stat['total']) * 100)
                : 0;
        }

        return $topicStats;
    }
}
