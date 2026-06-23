<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\CompanyRepositoryInterface;
use App\Contracts\Repositories\ShortUrlRepositoryInterface;
use App\DTOs\CreateCompanyDTO;
use App\DTOs\InviteUserDTO;
use App\Http\Requests\SuperAdmin\CreateCompanyRequest;
use App\Http\Requests\SuperAdmin\SendInvitationRequest;
use App\Models\Company;
use App\Services\CompanyService;
use App\Services\InvitationService;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function __construct(
        private CompanyRepositoryInterface $companyRepository,
        private ShortUrlRepositoryInterface $shortUrlRepository,
        private CompanyService $companyService,
        private InvitationService $invitationService,
    ) {
    }

    public function dashboard()
    {
        $companies = $this->companyRepository
            ->getCompaniesWithCounts();

        return view(
            'superadmin.dashboard',
            compact('companies')
        );
    }

    public function shortUrls()
    {
        $shortUrls = $this->shortUrlRepository
            ->paginateForSuperAdmin();

        return view(
            'superadmin.short-urls',
            compact('shortUrls')
        );
    }

    public function showInviteForm(
        Company $company
    ) {
        return view(
            'superadmin.invite',
            compact('company')
        );
    }

    public function sendInvitation(
        SendInvitationRequest $request,
        Company $company
    ) {
        $dto = InviteUserDTO::fromRequest(
            $request,
            $company,
            Auth::id()
        );

        $this->invitationService->send($dto);

        return back()->with(
            'success',
            'Invitation sent to ' . $dto->email
        );
    }

    public function createCompanyForm()
    {   
        return view(
            'superadmin.create-company'
        );
    }

    public function createCompany(
        CreateCompanyRequest $request
    ) {
        $company = $this->companyService
            ->create(
                CreateCompanyDTO::fromRequest(
                    $request
                )
            );

        return redirect()
            ->route(
                'superadmin.invite.form',
                $company
            )
            ->with(
                'success',
                'Company created. Now invite an Admin.'
            );
    }
}