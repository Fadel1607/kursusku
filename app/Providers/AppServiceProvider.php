<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Project ini memakai Bootstrap, jadi link pagination harus bergaya Bootstrap
        // (bawaan Laravel bergaya Tailwind dan akan tampil rusak tanpa Tailwind).
        Paginator::useBootstrapFive();

        Gate::define('delete-records', fn (User $user) => $user->isAdmin());
        Gate::define('manage-staff', fn (User $user) => $user->isAdmin());
    }
}
