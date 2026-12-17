<?php

namespace App\Providers;

use App\Models\Production;
use App\Services\KonveksiService;
use App\Support\Fmt;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(KonveksiService::class);
    }

    public function boot(): void
    {
        // Share pending verification badge count to admin layout
        View::composer('layouts.admin', function ($view): void {
            $pendingCount = (int) Production::query()
                ->pending()
                ->sum('jumlah');

            $view->with('pendingVerifikasiCount', $pendingCount);
        });

        // Allow {{ Fmt::rupiah(...) }} without @php use in every view
        Blade::directive('rupiah', function (string $expression): string {
            return "<?php echo \\App\\Support\\Fmt::rupiah($expression); ?>";
        });

        Blade::directive('pcs', function (string $expression): string {
            return "<?php echo \\App\\Support\\Fmt::pcs($expression); ?>";
        });
    }
}
