<?php

namespace Modules\VisualBuilder\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Modules\VisualBuilder\VisualBuilderServiceProvider;

class HandleVisualBuilderInertiaRequests extends Middleware
{
    /**
     * Standalone root layout shipped by celios/visual-builder.
     *
     * @var string
     */
    protected $rootView = 'visual-builder::app';

    public function version(Request $request): ?string
    {
        $published = public_path('vendor/celios/visual-builder/visual-builder.js');
        if (is_file($published)) {
            return hash_file('xxh128', $published) ?: null;
        }

        $bundled = VisualBuilderServiceProvider::distPath('visual-builder.js');
        if (is_file($bundled)) {
            return hash_file('xxh128', $bundled) ?: null;
        }

        return parent::version($request);
    }
}
