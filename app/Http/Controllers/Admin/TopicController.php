<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TopicController extends Controller
{
    /**
     * Affiche la liste des thèmes
     */
    public function index()
    {
        $topics = Topic::withCount(['questions', 'questions as active_questions_count' => function ($query) {
            $query->where('active', true);
        }])
            ->withCount('sessionTopics')
            ->orderBy('sort_order')
            ->get();

        $stats = [
            'total' => $topics->count(),
            'active' => $topics->where('active', true)->count(),
            'total_questions' => $topics->sum('questions_count'),
            'active_questions' => $topics->sum('active_questions_count'),
        ];

        return view('admin.topics.index', compact('topics', 'stats'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin.topics.create');
    }

    /**
     * Enregistre un nouveau thème
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:60', 'unique:topics'],
            'label' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:10'],
            'color' => ['nullable', 'string', 'max:20'],
            'active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $maxOrder = Topic::max('sort_order') ?? 0;
        $validated['sort_order'] = $maxOrder + 1;

        Topic::create($validated);

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Thème créé avec succès.');
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Topic $topic)
    {
        return view('admin.topics.edit', compact('topic'));
    }

    /**
     * Met à jour un thème
     */
    public function update(Request $request, Topic $topic)
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:60', Rule::unique('topics')->ignore($topic->id)],
            'label' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:10'],
            'color' => ['nullable', 'string', 'max:20'],
            'active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $topic->update($validated);

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Thème mis à jour avec succès.');
    }

    /**
     * Active/désactive un thème
     */
    public function toggleActive(Topic $topic)
    {
        $topic->active = !$topic->active;
        $topic->save();

        $status = $topic->active ? 'activé' : 'désactivé';
        return back()->with('success', "Thème {$status} avec succès.");
    }

    /**
     * Réordonne les thèmes
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'orders' => ['required', 'array'],
            'orders.*.id' => ['required', 'exists:topics,id'],
            'orders.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['orders'] as $item) {
            Topic::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Supprime un thème (seulement si aucune question associée)
     */
    public function destroy(Topic $topic)
    {
        if ($topic->questions()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un thème qui contient des questions.');
        }

        $topic->delete();

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Thème supprimé avec succès.');
    }
}
