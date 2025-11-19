<?php

namespace Acme\MassActions;

use Acme\MassActions\View\Components\MassActionsForm;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class MassActionsServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'mass-actions');
        Blade::component('mass-actions-form', MassActionsForm::class);
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
