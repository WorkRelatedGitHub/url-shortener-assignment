<?php

namespace App\Contracts\Repositories;

use App\DTOs\InviteUserDTO;
use App\Models\Invitation;
use Illuminate\Support\Collection;

interface InvitationRepositoryInterface
{
    public function findPendingInvitation(
        int $companyId,
        string $email
    ): ?Invitation;

    public function create(
        InviteUserDTO $dto
    ): Invitation;

    public function getCompanyInvitations(
        int $companyId
    ): Collection;
}