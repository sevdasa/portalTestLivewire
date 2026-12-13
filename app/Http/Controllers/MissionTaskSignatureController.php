<?php

namespace App\Http\Controllers;

use App\Models\MissionRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class MissionTaskSignatureController extends Controller
{
    public function __invoke(Request $request, int $revisionId, string $kind, int $taskId): StreamedResponse
    {
        abort_unless($kind === 'task', 404);
        $revision = MissionRevision::query()->findOrFail($revisionId);
        $mission = $revision->mission()->firstOrFail();
        $userId = (int) $request->user()->id;

        abort_unless((int) $mission->current_version === (int) $revision->version, 404);
        abort_unless(
            (int) $mission->requester_id === $userId
            || (int) $revision->hr_id === $userId
            || $revision->tasks()->where('assignee_id', $userId)->whereIn('status', ['pending', 'approved'])->exists(),
            403
        );

        $task = $revision->tasks()->whereKey($taskId)->where('status', 'approved')->firstOrFail();
        $path = $task->signature_path;
        $disk = Storage::disk('signatures');

        abort_unless(is_string($path) && $path !== '' && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
