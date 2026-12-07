<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\FigureController;
use App\Http\Controllers\CultureController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rute Fitur Utama (Publik)
Route::get('/timeline', [TimelineController::class, 'index'])->name('timeline.index');
Route::get('/timeline/{id}', [TimelineController::class, 'show'])->name('timeline.show');

Route::get('/map', [MapController::class, 'index'])->name('map.index');

Route::get('/figures', [FigureController::class, 'index'])->name('figures.index');
Route::get('/figures/{id}', [FigureController::class, 'show'])->name('figures.show');

Route::get('/cultures', [CultureController::class, 'index'])->name('cultures.index');
Route::get('/cultures/{id}', [CultureController::class, 'show'])->name('cultures.show');

Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');

// Rute Autentikasi (Login, Register, Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// RUTE YANG MEMERLUKAN LOGIN (SISWA & ADMIN)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Siswa
    Route::get('/dashboard', function () {
        return view('dashboard.user');
    })->name('dashboard');

    // Rute Simpan Materi (Bookmark)
    Route::post('/bookmark', function(\Illuminate\Http\Request $request) {
        if (!auth()->check()) return response()->json(['status' => 'login_required']);
        
        $exists = \App\Models\Bookmark::where('user_id', auth()->id())
                    ->where('item_type', $request->item_type)
                    ->where('item_id', $request->item_id)->first();
                    
        if ($exists) {
            $exists->delete();
            return response()->json(['status' => 'removed']);
        }

        \App\Models\Bookmark::create([
            'user_id' => auth()->id(),
            'item_type' => $request->item_type,
            'item_id' => $request->item_id
        ]);
        return response()->json(['status' => 'saved']);
    });

    // Rute Simpan Skor Kuis
    Route::post('/quiz/save-score', function(\Illuminate\Http\Request $request) {
        if(auth()->check()) {
            \App\Models\QuizHistory::create([
                'user_id' => auth()->id(),
                'score' => $request->score,
                'correct_answers' => $request->correct_answers,
                'total_questions' => $request->total_questions,
            ]);
        }
        return response()->json(['status' => 'success']);
    });

    // Rute Catat Riwayat Penjelajahan
    Route::post('/history/save', function(\Illuminate\Http\Request $request) {
        if(auth()->check()) {
            $exists = \App\Models\ExplorationHistory::where('user_id', auth()->id())
                        ->where('item_type', $request->item_type)
                        ->where('item_id', $request->item_id)
                        ->whereDate('created_at', now()->today())->first();
                        
            if(!$exists) {
                \App\Models\ExplorationHistory::create([
                    'user_id' => auth()->id(),
                    'item_type' => $request->item_type,
                    'item_id' => $request->item_id,
                    'title' => $request->title,
                ]);
            }
        }
        return response()->json(['status' => 'success']);
    });

    // ==========================================
    // RUTE KHUSUS ADMIN
    // ==========================================
    Route::prefix('admin')->name('admin.')->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('dashboard.admin');
        })->name('dashboard');

        // CRUD Tokoh Sejarah
        Route::resource('/figures', \App\Http\Controllers\Admin\FigureController::class);

        // CRUD Budaya (BARU)
        Route::resource('/cultures', \App\Http\Controllers\Admin\CultureController::class);
    });

});