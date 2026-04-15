<?php

use App\Http\Controllers\Admin\PerformanceController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques (non authentifiées)
|--------------------------------------------------------------------------
*/

// Redirection de la racine vers la page de connexion
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Déconnexion (accessible uniquement si connecté)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Routes protégées (utilisateurs authentifiés)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Routes Quiz (étudiant)
    |--------------------------------------------------------------------------
    */
    Route::prefix('quiz')->name('quiz.')->group(function () {
        // Configuration et démarrage
        Route::get('/setup', [QuizController::class, 'setup'])->name('setup');
        Route::post('/start', [QuizController::class, 'start'])->name('start');
        Route::get('/count', [QuizController::class, 'count'])->name('count'); // AJAX pour compter les questions

        // Session active
        Route::get('/{session}/play', [QuizController::class, 'play'])->name('play');
        Route::post('/{session}/answer', [QuizController::class, 'answer'])->name('answer');
        Route::post('/{session}/next', [QuizController::class, 'next'])->name('next');
        Route::post('/{session}/previous', [QuizController::class, 'previous'])->name('previous');
        Route::post('/{session}/finish', [QuizController::class, 'finish'])->name('finish');
        Route::get('/{session}/progress', [QuizController::class, 'progress'])->name('progress'); // AJAX progression

        // Résultats
        Route::get('/{session}/result', [QuizController::class, 'result'])->name('result');
    });

    /*
    |--------------------------------------------------------------------------
    | Routes Historique (étudiant)
    |--------------------------------------------------------------------------
    */
    Route::prefix('history')->name('history.')->group(function () {
        Route::get('/', [SessionController::class, 'index'])->name('index');
        Route::get('/{session}', [SessionController::class, 'show'])->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | Routes Administration (admin uniquement)
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        // Tableau de bord admin (redirection vers performances)
        Route::get('/', function () {
            return redirect()->route('admin.perf.index');
        });

        /*
        |----------------------------------------------------------------------
        | Gestion des étudiants
        |----------------------------------------------------------------------
        */
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}', [UserController::class, 'show'])->name('show');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::patch('/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('toggle-active');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

        /*
        |----------------------------------------------------------------------
        | Performances globales
        |----------------------------------------------------------------------
        */
        Route::prefix('perf')->name('perf.')->group(function () {
            Route::get('/', [PerformanceController::class, 'index'])->name('index');
        });

        /*
        |----------------------------------------------------------------------
        | Toutes les sessions
        |----------------------------------------------------------------------
        */
        Route::prefix('sessions')->name('sessions.')->group(function () {
            Route::get('/', [AdminSessionController::class, 'index'])->name('index');
            Route::get('/export', [AdminSessionController::class, 'export'])->name('export');
            Route::get('/{session}', [AdminSessionController::class, 'show'])->name('show');
            Route::delete('/{session}', [AdminSessionController::class, 'destroy'])->name('destroy');
        });

        /*
        |----------------------------------------------------------------------
        | Gestion des thèmes
        |----------------------------------------------------------------------
        */
        Route::prefix('topics')->name('topics.')->group(function () {
            Route::get('/', [TopicController::class, 'index'])->name('index');
            Route::get('/create', [TopicController::class, 'create'])->name('create');
            Route::post('/', [TopicController::class, 'store'])->name('store');
            Route::get('/{topic}/edit', [TopicController::class, 'edit'])->name('edit');
            Route::put('/{topic}', [TopicController::class, 'update'])->name('update');
            Route::patch('/{topic}/toggle-active', [TopicController::class, 'toggleActive'])->name('toggle-active');
            Route::post('/reorder', [TopicController::class, 'reorder'])->name('reorder');
            Route::delete('/{topic}', [TopicController::class, 'destroy'])->name('destroy');
        });

        /*
        |----------------------------------------------------------------------
        | Gestion des questions
        |----------------------------------------------------------------------
        */
        Route::prefix('questions')->name('questions.')->group(function () {
            Route::get('/', [QuestionController::class, 'index'])->name('index');
            Route::get('/create', [QuestionController::class, 'create'])->name('create');
            Route::post('/', [QuestionController::class, 'store'])->name('store');
            Route::get('/{question}', [QuestionController::class, 'show'])->name('show');
            Route::get('/{question}/edit', [QuestionController::class, 'edit'])->name('edit');
            Route::put('/{question}', [QuestionController::class, 'update'])->name('update');
            Route::patch('/{question}/toggle-active', [QuestionController::class, 'toggleActive'])->name('toggle-active');
            Route::post('/{question}/duplicate', [QuestionController::class, 'duplicate'])->name('duplicate');
            Route::delete('/{question}', [QuestionController::class, 'destroy'])->name('destroy');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Fallback pour les routes inexistantes
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
