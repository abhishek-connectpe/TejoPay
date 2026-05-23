<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('include.common.sidebar', function ($view) {
            if (Auth::check()) {
                $role = DB::table('users_roles')
                    ->join('roles', 'roles.id', '=', 'users_roles.role_id')
                    ->where('users_roles.user_id', Auth::id())
                    ->select('roles.slug')
                    ->first();
              
                $view->with('userRoles', $role);
            }
        });
    }
}
