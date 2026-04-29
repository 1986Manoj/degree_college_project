<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\UserPermission;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\RequestOptions;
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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $client = $user->client_id;

                // Fetch permissions for the logged-in user
                $permissions = UserPermission::where('plateform', 'web')
                    ->where('post',  $user->job_title)
                    ->pluck('status', 'slug')
                    ->toArray();
                $view->with('userPermissions', $permissions);
            }
        });
        
         Http::macro('ipv4', function () {
        return Http::withOptions([
            RequestOptions::FORCE_IP_RESOLVE => 'v4',
        ]);
    });
    
    }
}
