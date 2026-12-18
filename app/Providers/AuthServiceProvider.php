<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response;
use DB;
use Session;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gate::define('access-permission-superadmin', function(string $user) {
        //     return $user->kategori === 'superadmin';
        // });
        // Gate::define('access-permission-superadmin', function() {
        //     // $user = DB::table("account")->find(Session::get('idadmin'));
        //     return(session()->get("role") == 'superadmin'
        //         ? Response::allow()
        //         : Response::deny('Kamu harus superadmin untuk bisa akses halaman ini.')
        //     );
        // });
    }
}
