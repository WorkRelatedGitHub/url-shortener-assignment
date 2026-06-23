<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\InvitationRepositoryInterface;
use App\Contracts\Repositories\ShortUrlRepositoryInterface;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\InviteUserDTO;
use App\Http\Requests\SuperAdmin\SendInvitationRequest;
use App\Services\InvitationService;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct(
        private ShortUrlRepositoryInterface $shortUrlRepository,
        private UserRepositoryInterface $userRepository,
        private InvitationRepositoryInterface $invitationRepository,
        private InvitationService $invitationService,
    ) {
    }

    public function dashboard()
    {
        $admin = Auth::user();

        $shortUrls = $this->shortUrlRepository
            ->paginateForAdmin(
                $admin->company_id
            );

        $members = $this->userRepository
            ->getCompanyMembers(
                $admin->company_id
            );

        return view(
            'admin.dashboard',
            compact(
                'shortUrls',
                'members'
            )
        );
    }

    public function showInviteForm()
    {
        return view('admin.invite');
    }

    public function sendInvitation(
        SendInvitationRequest $request
    ) {
        $admin = Auth::user();

        $dto = new InviteUserDTO(
            companyId: $admin->company_id,
            invitedBy: $admin->id,
            email: $request->email,
            role: $request->role
        );

        $this->invitationService
            ->send($dto);

        return back()->with(
            'success',
            'Invitation sent to ' . $dto->email
        );
    }

    public function invitations()
    {
        $admin = Auth::user();

        $invitations = $this->invitationRepository
            ->getCompanyInvitations(
                $admin->company_id
            );

        return view(
            'admin.invitations',
            compact('invitations')
        );
    }
}