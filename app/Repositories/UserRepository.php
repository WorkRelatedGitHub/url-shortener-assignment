<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function getCompanyMembers(
        int $companyId
    ): Collection {

        return User::withCount('shortUrls')
            ->where(
                'company_id',
                $companyId
            )
            ->get();
    }
}