<?php

use Illuminate\Support\Facades\Route;
use Modules\VisualBuilder\Http\Controllers\VisualBuilderController;

Route::middleware(['web', 'auth'])
    ->prefix('admin/visual-builder')
    ->name('admin.visual_builder.')
    ->group(function () {
        Route::get('/{page}', [VisualBuilderController::class, 'edit'])->name('edit');
        Route::post('/{page}/draft', [VisualBuilderController::class, 'saveDraft'])->name('draft');
        Route::post('/{page}/publish', [VisualBuilderController::class, 'publish'])->name('publish');
    });
