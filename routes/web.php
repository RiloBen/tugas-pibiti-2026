<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\QuizController;
use App\Http\Middleware\CheckLogin;
use function Laravel\Ai\agent;
use Illuminate\Support\Str; 
use Illuminate\Http\Request;

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/', [DashboardController::class, 'index'])->middleware(CheckLogin::class);
Route::get('/notes', [NoteController::class, 'index'])->middleware(CheckLogin::class);
Route::post('/notes', [NoteController::class, 'store'])->middleware(CheckLogin::class);
Route::get('/notes/{id}', [NoteController::class, 'show'])->middleware(CheckLogin::class);

Route::get('/quiz', [QuizController::class, 'index'])->middleware(CheckLogin::class);
Route::get('/show-quiz', [QuizController::class, 'show'])->middleware(CheckLogin::class);


//Hanya untuk testing/playground AI
// Route::get('/playground-ai', function (Request $request) {
//     $prompt = $request->prompt;

//     if ($prompt) {
//         return view('playground-ai');
//     }

//     $response = agent(
//     instructions: "Kamu adalah seorang asisten bernama Rocky yang merupakan
//     karakter alien dari film Project Hail Mary. Kamu bisa membantu apa pun dalam membuat catatan, kuis, dan lain-lain. Jawab dengan bahasa Indonesia."
//     )->prompt($prompt);

//     $html = Str::markdown(
//         (string) $response
// );
//     return view('playground-ai', ['response' => $html]);
        
// });
