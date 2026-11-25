<?php

use Illuminate\Support\Facades\Route;
use Modules\VisualBuilder\Http\Controllers\VisualBuilderController;
use Modules\VisualBuilder\Http\Middleware\HandleVisualBuilderInertiaRequests;

Route::middleware(['web', 'auth', 'admin.access'])
    ->prefix('admin/visual-builder')
    ->name('admin.visual_builder.')
    ->group(function () {
        Route::get('/assets/{asset}', [VisualBuilderController::class, 'asset'])
            ->where('asset', 'visual-builder\.(js|css)')
            ->name('asset');

        Route::middleware([HandleVisualBuilderInertiaRequests::class])->group(function () {
            Route::get('/{page}', [VisualBuilderController::class, 'edit'])->name('edit');
            Route::post('/{page}/draft', [VisualBuilderController::class, 'saveDraft'])->name('draft');
            Route::post('/{page}/publish', [VisualBuilderController::class, 'publish'])->name('publish');
        });
    });
