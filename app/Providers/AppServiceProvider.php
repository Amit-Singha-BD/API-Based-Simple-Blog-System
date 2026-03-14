<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\ServiceProvider;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Policies\CategoryPolicy;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void{
        $this->app->singleton('siteSetting', function () {
            return cache()->remember('site_setting', 3600, function () {
                return Setting::first();
            });
        });
    }

    /* Bootstrap any application services. */
    public function boot(): void{
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        // View::composer('*', function($view){
        //     $setting = Setting::first();
        //     $view->with('setting', $setting);
        // });
    }
}
