<?php

declare(strict_types=1);

namespace App\Providers;

use App\Calculators\HourlyBillingCalculator;
use App\Contracts\BillingCalculatorInterface;
use App\Contracts\MejaBilliardRepositoryInterface;
use App\Contracts\SesiBillingRepositoryInterface;
use App\Repositories\EloquentMejaRepository;
use App\Repositories\EloquentSesiBillingRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            MejaBilliardRepositoryInterface::class,
            EloquentMejaRepository::class
        );

        $this->app->bind(
            SesiBillingRepositoryInterface::class,
            EloquentSesiBillingRepository::class
        );

        $this->app->bind(
            BillingCalculatorInterface::class,
            HourlyBillingCalculator::class
        );
    }

    public function boot(): void
    {
        //
    }
}
