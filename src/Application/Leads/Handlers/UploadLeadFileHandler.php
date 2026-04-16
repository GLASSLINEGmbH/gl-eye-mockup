<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Src\Application\Leads\Commands\UploadLeadFileCommand;
use Src\Domain\Leads\Entities\LeadFile;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class UploadLeadFileHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(UploadLeadFileCommand $command): LeadFile
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead || $lead->workspace_id !== $command->workspaceId) {
            throw new ModelNotFoundException('Lead not found');
        }

        // Store file
        $path = $command->file->store("workspaces/{$command->workspaceId}/leads/{$command->leadId}/files", 'public');

        // Create file record
        /** @var LeadFile $leadFile */
        $leadFile = $lead->files()->create([
            'user_id' => $command->userId,
            'title' => $command->file->getClientOriginalName(),
            'filename' => $command->file->getClientOriginalName(),
            'path' => Storage::url($path),
            'mime_type' => $command->file->getMimeType(),
            'size' => $command->file->getSize(),
        ]);

        // Log activity
        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'file_uploaded',
            'activity_type' => 'file',
            'content' => "File uploaded: {$leadFile->filename}",
            'metadata' => [
                'file_id' => $leadFile->id,
                'filename' => $leadFile->filename,
                'size' => $leadFile->size,
            ],
        ]);

        return $leadFile;
    }
}
