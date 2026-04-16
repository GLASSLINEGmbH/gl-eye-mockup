<?php

declare(strict_types=1);

namespace Src\Presentation\ContactPartnersManagement\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\ContactPartners\Commands\CreateContactPartner\CreateContactPartnerCommand;
use Src\Application\ContactPartners\Commands\DeleteContactPartner\DeleteContactPartnerCommand;
use Src\Application\ContactPartners\Commands\UpdateContactPartner\UpdateContactPartnerCommand;
use Src\Application\ContactPartners\Data\CreateContactPartnerData;
use Src\Application\ContactPartners\Data\UpdateContactPartnerData;
use Src\Application\ContactPartners\Queries\GetContactPartner\GetContactPartnerQuery;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;
use Src\Presentation\ContactPartnersManagement\Requests\StoreContactPartnerRequest;
use Src\Presentation\ContactPartnersManagement\Requests\UpdateContactPartnerRequest;
use Src\Presentation\ContactPartnersManagement\Resources\ContactPartnerResource;

class ContactPartnerApiController
{
    public function __construct(
        private readonly CommandBusContract $commandBus,
        private readonly QueryBusContract $queryBus
    ) {}

    public function show(int $contactPartner): JsonResponse
    {
        $query = new GetContactPartnerQuery(new ContactPartnerId($contactPartner));
        $contactPartnerDTO = $this->queryBus->ask($query);

        return response()->json(new ContactPartnerResource($contactPartnerDTO));
    }

    public function store(StoreContactPartnerRequest $request): JsonResponse
    {
        $user = Auth::user();
        $workspaceId = $user?->current_workspace_id ?? 1;

        $data = new CreateContactPartnerData(
            name: $request->input('name'),
            workspaceId: $workspaceId,
            title: $request->input('title'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            fax: $request->input('fax'),
            imagePath: $request->hasFile('image') ? $request->file('image')->store('contact-partners', 'public') : null
        );

        $command = new CreateContactPartnerCommand($data);

        $partner = $this->commandBus->dispatch($command);

        return response()->json([
            'success' => true,
            'item' => new ContactPartnerResource($partner),
        ]);
    }

    public function update(UpdateContactPartnerRequest $request, int $contactPartner): JsonResponse
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('contact-partners', 'public');
        }

        $data = new UpdateContactPartnerData(
            id: $contactPartner,
            name: $request->input('name'),
            title: $request->input('title'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            fax: $request->input('fax'),
            imagePath: $imagePath
        );

        $command = new UpdateContactPartnerCommand($data);

        $partner = $this->commandBus->dispatch($command);

        return response()->json([
            'success' => true,
            'item' => new ContactPartnerResource($partner),
        ]);
    }

    public function destroy(int $contactPartner): JsonResponse
    {
        $command = new DeleteContactPartnerCommand(new ContactPartnerId($contactPartner));
        $this->commandBus->dispatch($command);

        return response()->json(['success' => true]);
    }
}
