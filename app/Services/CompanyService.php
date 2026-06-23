<?php

namespace App\Services;

use App\Contracts\Repositories\CompanyRepositoryInterface;
use App\DTOs\CreateCompanyDTO;
use App\Models\Company;

class CompanyService
{
    public function __construct(
        private CompanyRepositoryInterface $companyRepository
    ) {
    }

    public function create(
        CreateCompanyDTO $dto
    ): Company {
        return $this->companyRepository->create($dto);
    }
}