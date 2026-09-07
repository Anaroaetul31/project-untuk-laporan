<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        \Carbon\Carbon::setLocale('id');

        \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
            $lowStockCount = \App\Models\GudangBarang::whereColumn('stok', '<=', 'stok_minimum')->count();
            $latestPo = \App\Models\PurchaseOrder::with('pemasok')->latest()->first();
            $fakturPendingCount = \App\Models\FakturPemasok::where('status_pembayaran', '!=', 'lunas')->count();
            
            $totalNotif = 0;
            if ($lowStockCount > 0) $totalNotif++;
            if ($latestPo) $totalNotif++;
            if ($fakturPendingCount > 0) $totalNotif++;

            $view->with('globalNotif', [
                'lowStockCount' => $lowStockCount,
                'latestPo' => $latestPo,
                'fakturPendingCount' => $fakturPendingCount,
                'totalNotif' => $totalNotif,
            ]);
        });
    }
}
