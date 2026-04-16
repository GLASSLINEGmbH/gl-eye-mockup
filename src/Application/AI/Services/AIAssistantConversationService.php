<?php

declare(strict_types=1);

namespace Src\Application\AI\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AIAssistantConversationService
{
    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function createThread(int $userId, ?int $workspaceId, array $context = []): array
    {
        $id = DB::table('ai_assistant_threads')->insertGetId([
            'user_id' => $userId,
            'workspace_id' => $workspaceId,
            'title' => $context['title'] ?? null,
            'locale' => $context['locale'] ?? null,
            'context_area' => $context['context_area'] ?? null,
            'context_page' => $context['context_page'] ?? null,
            'current_url' => $context['current_url'] ?? null,
            'last_message_preview' => null,
            'last_message_at' => now(),
            'meta' => isset($context['meta']) ? json_encode($context['meta'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->getThread($id, $userId);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listThreads(int $userId, int $limit = 20): array
    {
        return DB::table('ai_assistant_threads')
            ->where('user_id', $userId)
            ->orderByDesc('last_message_at')
            ->limit($limit)
            ->get()
            ->map(fn ($thread) => $this->mapThread($thread))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function getThread(int $threadId, int $userId): array
    {
        $thread = DB::table('ai_assistant_threads')
            ->where('id', $threadId)
            ->where('user_id', $userId)
            ->first();

        if (! $thread) {
            throw new RuntimeException('AI thread not found.');
        }

        return $this->mapThread($thread);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getMessages(int $threadId, int $userId): array
    {
        $this->getThread($threadId, $userId);

        return DB::table('ai_assistant_messages')
            ->where('thread_id', $threadId)
            ->orderBy('created_at')
            ->get()
            ->map(fn ($message) => [
                'id' => $message->id,
                'role' => $message->role,
                'kind' => $message->kind,
                'content' => $message->content,
                'meta' => $this->decodeJson($message->meta),
                'created_at' => (string) $message->created_at,
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    public function appendMessage(int $threadId, string $role, string $content, string $kind = 'chat', array $meta = []): void
    {
        DB::table('ai_assistant_messages')->insert([
            'thread_id' => $threadId,
            'role' => $role,
            'kind' => $kind,
            'content' => $content,
            'meta' => ! empty($meta) ? json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->touchThread($threadId, $content);
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    public function getRecentConversation(int $threadId, int $userId, int $limit = 12): array
    {
        $this->getThread($threadId, $userId);

        return DB::table('ai_assistant_messages')
            ->where('thread_id', $threadId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get(['role', 'content'])
            ->reverse()
            ->values()
            ->map(fn ($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->all();
    }

    public function updateThreadMetadata(int $threadId, int $userId, ?string $title, ?string $preview): void
    {
        $this->getThread($threadId, $userId);

        DB::table('ai_assistant_threads')
            ->where('id', $threadId)
            ->update([
                'title' => $title,
                'last_message_preview' => $preview,
                'updated_at' => now(),
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function exportThread(int $threadId, int $userId): array
    {
        return [
            'thread' => $this->getThread($threadId, $userId),
            'messages' => $this->getMessages($threadId, $userId),
        ];
    }

    private function touchThread(int $threadId, string $content): void
    {
        DB::table('ai_assistant_threads')
            ->where('id', $threadId)
            ->update([
                'last_message_preview' => mb_strimwidth(trim(preg_replace('/\s+/', ' ', $content) ?: ''), 0, 250, '...'),
                'last_message_at' => now(),
                'updated_at' => now(),
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function mapThread(object $thread): array
    {
        return [
            'id' => $thread->id,
            'title' => $thread->title,
            'locale' => $thread->locale,
            'context_area' => $thread->context_area,
            'context_page' => $thread->context_page,
            'current_url' => $thread->current_url,
            'last_message_preview' => $thread->last_message_preview,
            'last_message_at' => (string) $thread->last_message_at,
            'meta' => $this->decodeJson($thread->meta),
            'created_at' => (string) $thread->created_at,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJson(?string $value): ?array
    {
        if (! $value) {
            return null;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : null;
    }
}
