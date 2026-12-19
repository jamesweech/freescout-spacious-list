<?php

namespace Modules\SpaciousList\Providers;

use Illuminate\Support\ServiceProvider;

// Module alias
define('SPACIOUSLIST_MODULE', 'spaciouslist');

class SpaciousListServiceProvider extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->hooks();
    }

    /**
     * Module hooks.
     */
    public function hooks()
    {
        // The stylesheet is added after style.css and dark.css, so it can redefine them
        \Eventy::addFilter('stylesheets', function ($styles) {
            $styles[] = \Module::getPublicPath(SPACIOUSLIST_MODULE).'/css/module.css';

            return $styles;
        });
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
