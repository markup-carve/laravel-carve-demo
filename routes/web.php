<?php

declare(strict_types=1);

use App\Http\Controllers\AuthoringController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\ExtensionCatalogController;
use App\Http\Controllers\OptionsController;
use App\Http\Controllers\TiptapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DemoController::class, 'index'])->name('home');
Route::get('/blade-directive', [DemoController::class, 'bladeDirective'])->name('blade_directive');
Route::get('/facade', [DemoController::class, 'facade'])->name('facade');
Route::get('/service', [DemoController::class, 'service'])->name('service');
Route::get('/authoring', AuthoringController::class)->name('authoring');
Route::get('/form', [DemoController::class, 'form'])->name('form');
Route::post('/form', [DemoController::class, 'formSubmit'])->name('form.submit');
Route::get('/safe-mode', [DemoController::class, 'safeMode'])->name('safe_mode');
Route::get('/static-mode', [DemoController::class, 'staticMode'])->name('static_mode');
Route::get('/plain-text', [DemoController::class, 'plainText'])->name('plain_text');
Route::get('/includes', [DemoController::class, 'includes'])->name('includes');
Route::get('/extensions', [DemoController::class, 'extensions'])->name('extensions');
Route::get('/diagrams', [DemoController::class, 'diagrams'])->name('diagrams');
Route::get('/syntax', [DemoController::class, 'syntax'])->name('syntax');
Route::get('/code-lines', [DemoController::class, 'codeLines'])->name('code_lines');
Route::get('/render-targets', [DemoController::class, 'renderTargets'])->name('render_targets');
Route::get('/editor-preview', [DemoController::class, 'editorPreview'])->name('editor_preview');
Route::get('/tiptap', TiptapController::class)->name('tiptap');
Route::get('/options', OptionsController::class)->name('options');
Route::get('/extension-catalog', ExtensionCatalogController::class)->name('extension_catalog');
