<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\ProposalController;

Route::get('/', fn() => redirect()->route('proposals.edit'));

Route::get('/proposals/{id}/edit', [ProposalController::class, 'edit'])->name('proposals.edit');

// Realtime broadcast (tanpa simpan DB)
Route::post('/proposals/{id}/broadcast', [ProposalController::class, 'broadcast'])->name('proposals.broadcast');

// Autosave DB (tiap ±1 menit)
Route::put('/proposals/{id}', [ProposalController::class, 'update'])->name('proposals.update');
Route::get('/proposals/{proposal}/cache', [ProposalController::class, 'getCache']);
Route::post('/proposals/{proposal}/cache', [ProposalController::class, 'setCache']);


Route::get('/debug', [\App\Http\Controllers\DebugController::class, 'index']);
Route::post('/debug', [\App\Http\Controllers\DebugController::class, 'update']);
Route::get('/ws-test', function () {
    return view('ws-test');
});

use App\Events\DebugMessageSent;

Route::get('/send-debug', function () {
    Log::debug('DebugMessageSent event dipanggil!');
    broadcast(new DebugMessageSent('Halo dari Laravel Reverb!'));
    return 'Event terkirim';
});