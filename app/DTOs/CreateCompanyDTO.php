<?php

namespace App\DTOs;

use App\Http\Requests\SuperAdmin\CreateCompanyRequest;

class CreateCompanyDTO
{
    public function __construct(
        public readonly string $name,
    ) {}

    public static function fromRequest(
        CreateCompanyRequest $request
    ): self {
        return new self(
            name: $request->name,
        );
    }
}