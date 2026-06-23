<?php

namespace App\Repositories;

use App\Contracts\Repositories\InvitationRepositoryInterface;
use App\DTOs\InviteUserDTO;
use App\Models\Invitation;
use Illuminate\Support\Collection;

class InvitationRepository implements InvitationRepositoryInterface
{
    public function findPendingInvitation(
        int $companyId,
        string $email
    ): ?Invitation {
        return Invitation::where(
            'company_id',
            $companyId
        )
            ->where('email', $email)
            ->whereNull('accepted_at')
            ->first();
    }

    public function create(
        InviteUserDTO $dto
    ): Invitation {
        return Invitation::create([
            'company_id' => $dto->companyId,
            'invited_by' => $dto->invitedBy,
            'email' => $dto->email,
            'role' => $dto->role,
        ]);
    }
    public function getCompanyInvitations(
        int $companyId
    ): Collection {

        return Invitation::with([
            'invitedBy:id,name'
        ])
            ->where(
                'company_id',
                $companyId
            )
            ->latest()
            ->get();
    }
}