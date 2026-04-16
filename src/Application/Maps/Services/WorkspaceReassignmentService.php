<?php

declare(strict_types=1);

namespace Src\Application\Maps\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

/**
 * Reassigns a customer or lead to the correct workspace based on country code.
 *
 * After geocoding, the country code from Google is used to look up the matching
 * workspace. If the entity is already in the correct workspace, nothing happens.
 *
 * For leads, if the assigned seller doesn't belong to the new workspace,
 * the assignment is cleared.
 */
final class WorkspaceReassignmentService
{
    /**
     * Reassign a customer to the correct workspace based on country code.
     */
    public function reassignCustomer(Customer $customer, string $countryCode): void
    {
        $target = $this->resolveWorkspace($countryCode);

        if (! $target) {
            return; // No workspace for this country — leave as-is
        }

        if ($customer->workspace_id === $target['workspace_id']) {
            return; // Already correct
        }

        // Check for duplicate in target workspace
        $duplicate = Customer::withoutGlobalScopes()
            ->where('workspace_id', $target['workspace_id'])
            ->where('company', $customer->company)
            ->where('id', '!=', $customer->id)
            ->exists();

        if ($duplicate) {
            Log::warning("WorkspaceReassignment: skipping customer {$customer->id} ({$customer->company}) — duplicate exists in workspace {$target['workspace_id']}");

            return;
        }

        DB::transaction(function () use ($customer, $target) {
            $customer->update([
                'workspace_id' => $target['workspace_id'],
                'country_id' => $target['country_id'],
            ]);

            // Update all addresses to the new country
            $customer->addresses()->update(['country_id' => $target['country_id']]);
        });

        Log::info("WorkspaceReassignment: moved customer {$customer->id} ({$customer->company}) to workspace {$target['workspace_id']} ({$countryCode})");
    }

    /**
     * Reassign a lead to the correct workspace based on country code.
     * Clears assigned seller if they don't belong to the new workspace.
     */
    public function reassignLead(Lead $lead, string $countryCode): void
    {
        $target = $this->resolveWorkspace($countryCode);

        if (! $target) {
            return;
        }

        if ($lead->workspace_id === $target['workspace_id']) {
            return;
        }

        DB::transaction(function () use ($lead, $target) {
            $updates = ['workspace_id' => $target['workspace_id']];

            // Reassign seller if current one doesn't belong to the new workspace
            if ($lead->assigned_to_user_id) {
                $sellerInWorkspace = DB::table('user_workspace')
                    ->where('user_id', $lead->assigned_to_user_id)
                    ->where('workspace_id', $target['workspace_id'])
                    ->exists();

                if (! $sellerInWorkspace) {
                    $newSellerId = $this->findSellerForWorkspace($target['workspace_id']);
                    $updates['assigned_to_user_id'] = $newSellerId;
                    Log::info("WorkspaceReassignment: reassigned lead {$lead->id} seller from {$lead->assigned_to_user_id} to " . ($newSellerId ?? 'none') . " (workspace {$target['workspace_id']})");
                }
            } else {
                // Lead had no seller — assign one from the new workspace
                $newSellerId = $this->findSellerForWorkspace($target['workspace_id']);
                if ($newSellerId) {
                    $updates['assigned_to_user_id'] = $newSellerId;
                    Log::info("WorkspaceReassignment: assigned lead {$lead->id} to seller {$newSellerId} (workspace {$target['workspace_id']})");
                }
            }

            $lead->update($updates);
        });

        Log::info("WorkspaceReassignment: moved lead {$lead->id} to workspace {$target['workspace_id']} ({$countryCode})");
    }

    /**
     * Find a seller in the given workspace with the fewest assigned leads (round-robin).
     */
    private function findSellerForWorkspace(int $workspaceId): ?int
    {
        // Get all sales reps in this workspace
        $seller = DB::table('user_workspace')
            ->join('user_roles', 'user_workspace.user_id', '=', 'user_roles.user_id')
            ->join('roles', 'user_roles.role_id', '=', 'roles.id')
            ->where('user_workspace.workspace_id', $workspaceId)
            ->whereIn('roles.name', ['Sales Representative', 'External Sales Representative'])
            ->select('user_workspace.user_id')
            ->selectSub(
                DB::table('leads')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('leads.assigned_to_user_id', 'user_workspace.user_id')
                    ->where('leads.workspace_id', $workspaceId),
                'lead_count'
            )
            ->orderBy('lead_count')
            ->first();

        return $seller?->user_id ? (int) $seller->user_id : null;
    }

    /**
     * Look up workspace by country code.
     *
     * @return array{workspace_id: int, country_id: int}|null
     */
    private function resolveWorkspace(string $countryCode): ?array
    {
        $row = DB::table('workspaces')
            ->join('countries', 'workspaces.country_id', '=', 'countries.id')
            ->where('countries.code', $countryCode)
            ->select('workspaces.id as workspace_id', 'countries.id as country_id')
            ->first();

        if (! $row) {
            return null;
        }

        return [
            'workspace_id' => (int) $row->workspace_id,
            'country_id' => (int) $row->country_id,
        ];
    }
}
