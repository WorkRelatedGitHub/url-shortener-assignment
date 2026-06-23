<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ShortUrlRepositoryInterface
{
    public function paginateForSuperAdmin(): LengthAwarePaginator;

    public function paginateForAdmin(
        int $companyId
    ): LengthAwarePaginator;
}