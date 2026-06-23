<?php

namespace App\Repositories;

use App\Contracts\Repositories\CompanyRepositoryInterface;
use App\DTOs\CreateCompanyDTO;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function getCompaniesWithCounts(): LengthAwarePaginator
    {
        return Company::withCount([
            'users',
            'shortUrls',
        ])->paginate(10);
    }

    public function create(CreateCompanyDTO $dto): Company
    {
        return Company::create([
            'name' => $dto->name,
            'slug' => Str::slug($dto->name),
        ]);
    }
}