<?php

namespace App\Repositories;

use App\Contracts\Repositories\ShortUrlRepositoryInterface;
use App\Models\ShortUrl;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ShortUrlRepository implements ShortUrlRepositoryInterface
{
    public function paginateForSuperAdmin(): LengthAwarePaginator
    {
        return ShortUrl::with([
            'company:id,name',
            'user:id,name',
        ])
        ->latest()
        ->paginate(20);
    }

    public function paginateForAdmin(
        int $companyId
    ): LengthAwarePaginator {
        return ShortUrl::with([
            'user:id,name',
        ])
        ->where(
            'company_id',
            $companyId
        )
        ->latest()
        ->paginate(10);
    }
}