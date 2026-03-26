<?php

namespace Modules\Admin\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Admin\Http\Middleware\AdminAuthenticated;
use Modules\Admin\Http\Middleware\EnsureSuperAdmin;
use Modules\Admin\Http\Middleware\RedirectOperatorsFromAdminOnly;

class AdminServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'admin');

        $this->app['router']->aliasMiddleware('admin.auth', AdminAuthenticated::class);
        $this->app['router']->aliasMiddleware('admin.super', EnsureSuperAdmin::class);
        $this->app['router']->aliasMiddleware('admin.restrict_operator', RedirectOperatorsFromAdminOnly::class);

        $this->app['router']
            ->middleware('web')
            ->group(__DIR__.'/../routes/web.php');
    }
}
