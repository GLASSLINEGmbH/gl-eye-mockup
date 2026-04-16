<?php

declare(strict_types=1);

namespace Src\Presentation\TerritoriesManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Territories\Entities\Region;

final class UserTerritoriesController extends Controller
{
    /**
     * Display the user's territories settings.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Check if user has Sales Representative role or is Super Admin
        if (! $user->isSales() && ! $user->hasRole('Super Admin')) {
            abort(403);
        }

        // Get regions grouped by country
        $countriesWithRegions = Country::where('is_active', true)
            ->has('regions')
            ->with([
                'regions' => function ($query) {
                    $query->with('postalCodes');
                },
            ])
            ->get();

        // Get user's current region IDs
        $userRegionIds = DB::table('user_territories')
            ->where('user_id', $user->id)
            ->pluck('region_id')
            ->toArray();

        return Inertia::render('Territories/Index', [
            'countriesWithRegions' => $countriesWithRegions,
            'userRegionIds' => $userRegionIds,
            'googleMapsApiKey' => config('services.google_maps.key'),
        ]);
    }

    /**
     * Update the user's territories.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        if (! $user->isSales() && ! $user->hasRole('Super Admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'region_ids' => ['required', 'array'],
            'region_ids.*' => ['integer', 'exists:regions,id'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            // Remove old territories
            DB::table('user_territories')->where('user_id', $user->id)->delete();

            // Add new territories
            $data = array_map(fn ($regionId) => [
                'user_id' => $user->id,
                'region_id' => $regionId,
                'assigned_at' => now(),
                'assigned_by' => $user->id, // Assigned by self
            ], $validated['region_ids']);

            DB::table('user_territories')->insert($data);
        });

        return back()->with('success', 'Territories updated successfully.');
    }
}
