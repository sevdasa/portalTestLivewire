<?php

namespace App\Http\Controllers;

use App\Models\MissionRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class MissionRequesterSignatureController extends Controller
{
    public function __invoke(Request $request, int $revisionId): StreamedResponse
    {
        $revision = MissionRevision::query()->findOrFail($revisionId);
        $mission = $revision->mission()->firstOrFail();
        $userId = (int) $request->user()->id;

        abort_unless((int) $mission->current_version === (int) $revision->version, 404);

        $isRequester = (int) $mission->requester_id === $userId;
        $canReview = $mission->status === 'submitted' && $revision->tasks()
            ->where('assignee_id', $userId)
            ->where('status', 'pending')
            ->exists();
        $canIssue = $mission->status === 'hr_pending' && (int) $revision->hr_id === $userId;

        abort_unless($isRequester || $canReview || $canIssue, 403);

        $path = $revision->requester_signature_path;
        $disk = Storage::disk('signatures');

        abort_unless(is_string($path) && $path !== '' && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
