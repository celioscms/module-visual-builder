<?php

namespace Modules\VisualBuilder;

use Celios\Core\Services\ModuleRegistry;
use Illuminate\Support\ServiceProvider;

class VisualBuilderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (file_exists(__DIR__.'/Config/visual_builder.php')) {
            $this->mergeConfigFrom(__DIR__.'/Config/visual_builder.php', 'visual_builder');
        }
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/Config/visual_builder.php' => config_path('visual_builder.php'),
            ], 'visual-builder-config');

            $this->publishes([
                __DIR__.'/Resources/dist' => public_path('vendor/celios/visual-builder'),
            ], 'visual-builder-assets');
        }

        if (is_dir(__DIR__.'/Resources/views')) {
            $this->loadViewsFrom(__DIR__.'/Resources/views', 'visual-builder');
        }

        if (file_exists(__DIR__.'/Routes/web.php')) {
            $this->loadRoutesFrom(__DIR__.'/Routes/web.php');
        }

        if (class_exists(ModuleRegistry::class)) {
            ModuleRegistry::registerNamespace('visual_builder', 'Modules\\VisualBuilder\\');
            ModuleRegistry::registerModule('visual_builder', [
                'name' => 'Visual Page Designer (Vue 3 + Inertia)',
                'description' => 'Interactive full-screen visual drag-and-drop page builder with live multi-device preview.',
                'icon' => 'heroicon-o-paint-brush',
            ]);
        }
    }

    public static function distPath(string $asset): string
    {
        return __DIR__.'/Resources/dist/'.$asset;
    }

    public static function assetUrl(string $asset): string
    {
        $published = public_path('vendor/celios/visual-builder/'.$asset);
        if (is_file($published)) {
            return asset('vendor/celios/visual-builder/'.$asset).'?v='.filemtime($published);
        }

        $bundled = self::distPath($asset);
        $version = is_file($bundled) ? (string) filemtime($bundled) : '1';

        return route('admin.visual_builder.asset', [
            'asset' => $asset,
            'v' => $version,
        ]);
    }
}
