<?php

namespace App\Contracts\Repositories;

use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    public function getCompanyMembers(
        int $companyId
    ): Collection;
}