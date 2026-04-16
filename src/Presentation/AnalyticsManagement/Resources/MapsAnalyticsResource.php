<?php

declare(strict_types=1);

namespace Src\Presentation\AnalyticsManagement\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

final class MapsAnalyticsResource extends JsonResource
{
    /**
     * Transform the resource into an array
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'kpiCards' => $this->resource['kpiCards'] ?? [],
            'chartData' => $this->resource['chartData'] ?? [],
            'tableData' => $this->resource['tableData'] ?? [],
            'mapData' => $this->resource['mapData'] ?? [],
        ];
    }
}
