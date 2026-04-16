<?php

declare(strict_types=1);

namespace Src\Presentation\ContactPartnersManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\ContactPartners\Data\ContactPartnerDTO;
use Src\Application\ContactPartners\Data\ContactPartnerListDTO;

/**
 * Resource for ContactPartners Index page.
 *
 * Encapsulates the data structure for the Inertia ContactPartners/Index page.
 */
final class ContactPartnersIndexResource extends JsonResource
{
    public static function fromResult(
        ContactPartnerListDTO $result,
        Request $request,
        array $can
    ): self {
        $data = [
            // Paginated contact partners - match Laravel pagination format
            'contactPartners' => [
                'data' => $result->contactPartners,
                'current_page' => $result->currentPage,
                'last_page' => $result->lastPage,
                'per_page' => $result->perPage,
                'total' => $result->total,
                'from' => (($result->currentPage - 1) * $result->perPage) + 1,
                'to' => min($result->currentPage * $result->perPage, $result->total),
            ],

            // Applied filters - for URL state sync
            'filters' => [
                'search' => $request->input('search', ''),
                'per_page' => (int) $request->input('per_page', 20),
                'sort_by' => $request->input('sort_by', 'name'),
                'sort_direction' => $request->input('sort_direction', 'asc'),
            ],

            // Permissions
            'can' => $can,
        ];

        return new self($data);
    }

    public function toArray(?Request $request = null): array
    {
        $data = $this->resource;

        // Convert ContactPartnerDTO objects to arrays
        if (isset($data['contactPartners']['data']) && is_array($data['contactPartners']['data'])) {
            $data['contactPartners']['data'] = array_map(function ($contactPartner) {
                return $contactPartner instanceof ContactPartnerDTO
                    ? get_object_vars($contactPartner)
                    : (array) $contactPartner;
            }, $data['contactPartners']['data']);
        }

        return $data;
    }
}
