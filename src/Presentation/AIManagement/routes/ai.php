<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\AIManagement\Controllers\AIAssistantController;

Route::middleware(['auth'])->group(function () {
    Route::get('/ai-assistant', [AIAssistantController::class, 'index'])->name('ai-assistant.index');
    Route::get('/ai-assistant/threads', [AIAssistantController::class, 'threads'])->name('ai-assistant.threads');
    Route::get('/ai-assistant/threads/{threadId}', [AIAssistantController::class, 'showThread'])->name('ai-assistant.threads.show');
    Route::post('/ai-assistant/overview', [AIAssistantController::class, 'overview'])->name('ai-assistant.overview');
    Route::post('/ai-assistant/chat', [AIAssistantController::class, 'chat'])->name('ai-assistant.chat');
    Route::post('/ai-assistant/report', [AIAssistantController::class, 'report'])->name('ai-assistant.report');
    Route::post('/ai-assistant/transcribe', [AIAssistantController::class, 'transcribe'])->name('ai-assistant.transcribe');
});
