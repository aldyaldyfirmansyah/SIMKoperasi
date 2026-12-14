<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // <-- Tambahkan ini
use App\Models\User;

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
    // Superadmin: Akses Penuh
    Gate::before(function (User $user, $ability) {
        if ($user->role === 'superadmin') {
            return true;
        }
    });

    // Gate khusus Keuangan & Superadmin
    Gate::define('manage-preorder', function (User $user) {
        return in_array($user->role, ['superadmin', 'keuangan']);
    });

    // Gate khusus Supplier (Melihat Rekap & Status Belanja)
    Gate::define('view-list_belanja', function (User $user) {
        return in_array($user->role, ['superadmin', 'keuangan', 'supplier']);
    });

    // Gate khusus Aslap (Pemeriksaan & Verifikasi Fisik Barang)
    Gate::define('verify-delivery', function (User $user) {
        return in_array($user->role, ['superadmin', 'aslap']);
    });
}
}
