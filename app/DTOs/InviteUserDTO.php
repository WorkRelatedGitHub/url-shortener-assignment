<?php

namespace App\DTOs;

use App\Http\Requests\SuperAdmin\SendInvitationRequest;
use App\Models\Company;
use App\Models\User;

class InviteUserDTO
{
    public function __construct(
        public readonly int $companyId,
        public readonly int $invitedBy,
        public readonly string $email,
        public readonly string $role,
    ) {}

    public static function fromRequest(
        SendInvitationRequest $request,
        Company $company,
        int $invitedBy
    ): self {
        return new self(
            companyId: $company->id,
            invitedBy: $invitedBy,
            email: $request->email,
            role: $request->role,
        );
    }

    public static function fromAdmin(
        SendInvitationRequest $request,
        User $admin
    ): self {
        return new self(
            companyId: $admin->company_id,
            invitedBy: $admin->id,
            email: $request->email,
            role: $request->role,
        );
    }
}