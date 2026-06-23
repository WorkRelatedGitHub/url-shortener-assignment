<?php

namespace App\Providers;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Repositories\UserRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use App\Contracts\Repositories\CompanyRepositoryInterface;
use App\Contracts\Repositories\InvitationRepositoryInterface;
use App\Contracts\Repositories\ShortUrlRepositoryInterface;
use App\Repositories\ShortUrlRepository;

use App\Repositories\CompanyRepository;
use App\Repositories\InvitationRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CompanyRepositoryInterface::class,
            CompanyRepository::class
        );

        $this->app->bind(
            InvitationRepositoryInterface::class,
            InvitationRepository::class
        );
        $this->app->bind(
            ShortUrlRepositoryInterface::class,
            ShortUrlRepository::class
        );
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.default');
    }
}
