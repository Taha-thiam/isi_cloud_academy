<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    /**
     * Affiche la liste des questions
     */
    public function index(Request $request)
    {
        $query = Question::with(['topic', 'options']);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('question_text', 'ILIKE', "%{$search}%");
        }

        if ($request->filled('topic')) {
            $query->where('topic_id', $request->topic);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('active')) {
            $query->where('active', $request->active === 'true');
        }

        $questions = $query->orderBy('topic_id')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $topics = Topic::active()->ordered()->get();

        $stats = [
            'total' => Question::count(),
            'active' => Question::where('active', true)->count(),
            'inactive' => Question::where('active', false)->count(),
            'by_level' => [
                'easy' => Question::where('level', 'easy')->count(),
                'medium' => Question::where('level', 'medium')->count(),
                'hard' => Question::where('level', 'hard')->count(),
            ],
        ];

        return view('admin.questions.index', compact('questions', 'topics', 'stats'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $topics = Topic::active()->ordered()->get();
        return view('admin.questions.create', compact('topics'));
    }

    /**
     * Enregistre une nouvelle question
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'level' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'question_text' => ['required', 'string'],
            'code_snippet' => ['nullable', 'string'],
            'explanation' => ['nullable', 'string'],
            'correct_option_index' => ['required', 'integer', 'min:0', 'max:3'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string'],
            'active' => ['boolean'],
        ]);

        $question = Question::create([
            'topic_id' => $validated['topic_id'],
            'level' => $validated['level'],
            'question_text' => $validated['question_text'],
            'code_snippet' => $validated['code_snippet'],
            'explanation' => $validated['explanation'],
            'correct_option_index' => $validated['correct_option_index'],
            'active' => $request->boolean('active', true),
        ]);

        foreach ($validated['options'] as $index => $optionText) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_index' => $index,
                'option_text' => $optionText,
            ]);
        }

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question créée avec succès.');
    }

    /**
     * Affiche une question (optionnel)
     */
    public function show(Question $question)
    {
        $question->load(['topic', 'options']);
        $stats = [
            'appearances' => $question->sessionAnswers()->count(),
            'success_rate' => $question->successRate(),
        ];

        return view('admin.questions.show', compact('question', 'stats'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Question $question)
    {
        $question->load('options');
        $topics = Topic::active()->ordered()->get();

        return view('admin.questions.edit', compact('question', 'topics'));
    }

    /**
     * Met à jour une question
     */
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'level' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'question_text' => ['required', 'string'],
            'code_snippet' => ['nullable', 'string'],
            'explanation' => ['nullable', 'string'],
            'correct_option_index' => ['required', 'integer', 'min:0', 'max:3'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string'],
            'active' => ['boolean'],
        ]);

        $question->update([
            'topic_id' => $validated['topic_id'],
            'level' => $validated['level'],
            'question_text' => $validated['question_text'],
            'code_snippet' => $validated['code_snippet'],
            'explanation' => $validated['explanation'],
            'correct_option_index' => $validated['correct_option_index'],
            'active' => $request->boolean('active', true),
        ]);

        // Mise à jour des options
        $question->options()->delete();
        foreach ($validated['options'] as $index => $optionText) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_index' => $index,
                'option_text' => $optionText,
            ]);
        }

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question mise à jour avec succès.');
    }

    /**
     * Supprime une question
     */
    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question supprimée avec succès.');
    }

    /**
     * Active/désactive une question
     */
    public function toggleActive(Question $question)
    {
        $question->active = !$question->active;
        $question->save();

        $status = $question->active ? 'activée' : 'désactivée';
        return back()->with('success', "Question {$status} avec succès.");
    }

    /**
     * Duplique une question
     */
    public function duplicate(Question $question)
    {
        $newQuestion = $question->replicate();
        $newQuestion->question_text = $question->question_text . ' (Copie)';
        $newQuestion->save();

        foreach ($question->options as $option) {
            QuestionOption::create([
                'question_id' => $newQuestion->id,
                'option_index' => $option->option_index,
                'option_text' => $option->option_text,
            ]);
        }

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question dupliquée avec succès.');
    }
}
