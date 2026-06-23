<?php

namespace App\Contracts\Repositories;

use App\DTOs\CreateCompanyDTO;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CompanyRepositoryInterface
{
    public function getCompaniesWithCounts(): LengthAwarePaginator;

    public function create(CreateCompanyDTO $dto): Company;
}