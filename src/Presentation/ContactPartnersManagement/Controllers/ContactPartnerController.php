<?php

declare(strict_types=1);

namespace Src\Presentation\ContactPartnersManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\ContactPartners\Commands\CreateContactPartner\CreateContactPartnerCommand;
use Src\Application\ContactPartners\Commands\DeleteContactPartner\DeleteContactPartnerCommand;
use Src\Application\ContactPartners\Commands\UpdateContactPartner\UpdateContactPartnerCommand;
use Src\Application\ContactPartners\Data\CreateContactPartnerData;
use Src\Application\ContactPartners\Data\UpdateContactPartnerData;
use Src\Application\ContactPartners\Queries\GetContactPartner\GetContactPartnerQuery;
use Src\Application\ContactPartners\Queries\GetContactPartnerInitialData\GetContactPartnerInitialDataQuery;
use Src\Application\ContactPartners\Queries\ListContactPartners\ListContactPartnersQuery;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Presentation\ContactPartnersManagement\Requests\StoreContactPartnerRequest;
use Src\Presentation\ContactPartnersManagement\Requests\UpdateContactPartnerRequest;
use Src\Presentation\ContactPartnersManagement\Resources\ContactPartnersIndexResource;

/**
 * Controller for contact partner management.
 *
 * Handles listing, viewing, creating, updating, and managing contact partners.
 */
final class ContactPartnerController extends Controller
{
    public function __construct(
        private readonly QueryBusContract $queryBus,
        private readonly CommandBusContract $commandBus,
        private readonly WorkspaceService $workspaceService,
    ) {}

    /**
     * Display a listing of contact partners.
     */
    public function index(Request $request): InertiaResponse|RedirectResponse
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        if (! $activeWorkspace) {
            return redirect()
                ->route('dashboard')
                ->with('error', __('No workspace available. Please contact an administrator.'));
        }

        $workspaceId = $activeWorkspace->id;

        $query = new ListContactPartnersQuery(
            workspaceId: new WorkspaceId($workspaceId),
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 20),
            search: $request->input('search'),
            sortBy: $request->input('sort_by', 'name'),
            sortDirection: $request->input('sort_direction', 'asc'),
        );

        $result = $this->queryBus->ask($query);
        $initialData = $this->queryBus->ask(new GetContactPartnerInitialDataQuery($workspaceId));

        $canManage = Auth::user()?->can('create', ContactPartner::class) ?? false;

        $resource = ContactPartnersIndexResource::fromResult(
            result: $result,
            request: $request,
            can: [
                'create' => $canManage,
                'manage' => Auth::user()?->can('viewAny', ContactPartner::class) ?? false,
                'update' => $canManage,
                'delete' => $canManage,
            ],
        );

        return Inertia::render('ContactPartners/Index', [
            ...$resource->toArray($request),
            ...$initialData,
        ]);
    }

    /**
     * Display the specified contact partner.
     */
    public function show(int $contactPartner): InertiaResponse
    {
        $query = new GetContactPartnerQuery(new ContactPartnerId($contactPartner));
        $contactPartnerDTO = $this->queryBus->ask($query);

        $contactPartnerEntity = ContactPartner::find($contactPartner);

        return Inertia::render('ContactPartners/Show', [
            'contactPartner' => $contactPartnerDTO,
            'canEdit' => Auth::user()?->can('update', $contactPartnerEntity) ?? false,
            'canManage' => Auth::user()?->can('create', ContactPartner::class) ?? false,
        ]);
    }

    /**
     * Store a newly created contact partner.
     */
    public function store(StoreContactPartnerRequest $request): InertiaResponse|RedirectResponse|JsonResponse
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        if (! $activeWorkspace) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('No active workspace. Please contact an administrator.'));
        }

        $workspaceId = $activeWorkspace->id;

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('contact-partners', 'public');
        } elseif ($request->filled('image_path')) {
            $imagePath = $request->validated('image_path');
        }

        $data = new CreateContactPartnerData(
            name: $request->validated('name'),
            workspaceId: $workspaceId,
            title: $request->validated('title'),
            phone: $request->validated('phone'),
            email: $request->validated('email'),
            fax: $request->validated('fax'),
            imagePath: $imagePath,
            userId: $request->validated('user_id'),
        );

        $command = new CreateContactPartnerCommand($data);
        $contactPartner = $this->commandBus->dispatch($command);

        return back()->with('success', __('Contact partner created successfully.'));
    }

    /**
     * Update the specified contact partner.
     */
    public function update(UpdateContactPartnerRequest $request, ContactPartner $contactPartner): RedirectResponse|JsonResponse
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        if (! $activeWorkspace) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('No active workspace. Please contact an administrator.'));
        }

        $workspaceId = $activeWorkspace->id;

        // Handle image upload
        $imagePath = $contactPartner->image_path; // Keep existing if no new image
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($contactPartner->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($contactPartner->image_path);
            }
            $image = $request->file('image');
            $imagePath = $image->store('contact-partners', 'public');
        } elseif ($request->filled('image_path')) {
            $imagePath = $request->validated('image_path');
        }

        $data = new UpdateContactPartnerData(
            id: $contactPartner->id,
            name: $request->validated('name'),
            workspaceId: $workspaceId,
            title: $request->validated('title'),
            phone: $request->validated('phone'),
            email: $request->validated('email'),
            fax: $request->validated('fax'),
            imagePath: $imagePath,
            userId: $request->validated('user_id'),
        );

        $command = new UpdateContactPartnerCommand($data);
        $contactPartner = $this->commandBus->dispatch($command);

        return back()->with('success', __('Contact partner updated successfully.'));
    }

    /**
     * Remove the specified contact partner.
     */
    public function destroy(ContactPartner $contactPartner): RedirectResponse|JsonResponse
    {
        $this->commandBus->dispatch(
            new DeleteContactPartnerCommand(new ContactPartnerId($contactPartner->id))
        );

        return back()->with('success', __('Contact partner deleted successfully.'));
    }
}
