<?php

namespace App\Services;

use App\Contracts\Repositories\InvitationRepositoryInterface;
use App\DTOs\InviteUserDTO;
use Illuminate\Validation\ValidationException;

class InvitationService
{
    public function __construct(
        private InvitationRepositoryInterface $invitationRepository
    ) {
    }

    public function send(
        InviteUserDTO $dto
    ): void {

        $existing = $this->invitationRepository
            ->findPendingInvitation(
                $dto->companyId,
                $dto->email
            );

        if ($existing) {
            throw ValidationException::withMessages([
                'email' => [
                    'A pending invitation already exists for this email.'
                ]
            ]);
        }

        $this->invitationRepository->create($dto);
    }
}