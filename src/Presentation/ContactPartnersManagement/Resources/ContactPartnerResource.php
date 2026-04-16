<?php

declare(strict_types=1);

namespace Src\Presentation\ContactPartnersManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\ContactPartners\Data\ContactPartnerDTO;

/**
 * Resource for a single contact partner.
 */
final class ContactPartnerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(?Request $request = null): array
    {
        $contactPartner = $this->resource instanceof ContactPartnerDTO
            ? $this->resource
            : ContactPartnerDTO::fromEntity($this->resource);

        return [
            'id' => $contactPartner->id,
            'name' => $contactPartner->name,
            'workspaceId' => $contactPartner->workspaceId,
            'title' => $contactPartner->title,
            'phone' => $contactPartner->phone,
            'email' => $contactPartner->email,
            'fax' => $contactPartner->fax,
            'imagePath' => $contactPartner->imagePath,
            'imageUrl' => $contactPartner->imageUrl,
            'userId' => $contactPartner->userId,
            'displayName' => $contactPartner->displayName,
            'createdAt' => $contactPartner->createdAt,
            'updatedAt' => $contactPartner->updatedAt,
        ];
    }
}
