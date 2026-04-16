<?php

declare(strict_types=1);

namespace Src\Presentation\AnalyticsManagement\Controllers;

use App\Http\Controllers\Controller;
use BackedEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;

class StageOffersController extends Controller
{
    private WorkspaceService $workspaceService;

    public function __construct(WorkspaceService $workspaceService)
    {
        $this->workspaceService = $workspaceService;
    }

    /**
     * Return paginated offers for a given sales stage (JSON, for the dialog infinite scroll).
     */
    public function index(Request $request, string $stage): JsonResponse
    {
        // 1. Validate stage
        $validStages = array_column(OfferSalesStage::cases(), 'value');
        if (! in_array($stage, $validStages, true)) {
            return response()->json(['error' => 'Invalid stage'], 422);
        }

        // 2. Build Query
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();
        $user = auth()->user();
        
        $query = Offer::query()
            ->with(['customer'])
            ->where('sales_stage', $stage)
            ->when($activeWorkspace, fn ($q) => $q->where('workspace_id', $activeWorkspace->id))
            ->when(
                $user && ! $user->can('offers.view-all') && ! $user->hasRole('Super Admin'),
                fn ($q) => $q->where('user_id', $user->id)
            )
            ->when($request->input('start'), fn ($q, $s) => $q->whereDate('created_at', '>=', $s))
            ->when($request->input('end'),   fn ($q, $e) => $q->whereDate('created_at', '<=', $e))
            ->orderBy('created_at', 'desc');

        // 3. Paginate
        $paginated = $query->paginate(15);
        $stageEnum = OfferSalesStage::from($stage);

        return response()->json([
            'items'       => collect($paginated->items())->map(fn (Offer $o) => $this->mapOffer($o))->all(),
            'page'        => $paginated->currentPage(),
            'lastPage'    => $paginated->lastPage(),
            'total'       => $paginated->total(),
            'stage'       => $stage,
            'stageLabel'  => $stageEnum->label(),
            'percentage'  => $stageEnum->percentage(),
        ]);
    }

    private function mapOffer(Offer $offer): array
    {
        return [
            'id'           => $offer->id,
            'offerNo'      => $offer->offer_no,
            'title'        => $offer->title,
            'customerName' => $offer->customer?->display_name ?? '—',
            'status'       => $offer->status instanceof BackedEnum ? $offer->status->value : $offer->status,
            'statusLabel'  => $offer->status instanceof OfferStatus ? $offer->status->label() : (string) $offer->status,
            'total'        => (float) $offer->total,
            'createdAt'    => $offer->created_at->format('Y-m-d'),
            'validUntil'   => $offer->valid_until?->format('Y-m-d'),
            'pdfConfirmed' => $offer->pdf_preview_confirmed_at !== null,
        ];
    }
}
