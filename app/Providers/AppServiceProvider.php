<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Routing\Route;
use \Illuminate\Routing\Router;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (request()->is('admin/*')) {
            Paginator::defaultView('vendor.pagination.admin');
        } else {
            Paginator::defaultView('vendor.pagination.client');
        }



        Gate::before(function ($user, $ability) {
            if ($user->hasRole('SUPERADMIN')) {
                return true;
            }
            if ($user->hasPermission($ability)) {
                return true;
            }
            return null;
        });

        // Chức năng menu macro cho Route và Router
        Route::macro('forMenu', function ($label = null) {
            $this->action['is_menu'] = true;
            $this->action['menu_label'] = $label;
            return $this;
        });

        Router::macro('menuGroup', function ($groupLabel, $routes, $modelClass = null, $onlyModelClass = false) {
            $attributes = [
                'menu_group' => $groupLabel,
                'menu_model' => $modelClass,
                'only_model_class' => $onlyModelClass,
            ];
            $this->group($attributes, $routes);
        });
    }
}
