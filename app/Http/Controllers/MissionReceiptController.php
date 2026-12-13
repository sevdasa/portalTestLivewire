<?php

namespace App\Http\Controllers;

use App\Models\MissionRevision;
use App\Services\MissionWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

final class MissionReceiptController extends Controller
{
    public function store(Request $request, int $missionId, MissionWorkflow $workflow)
    {
        $data = $request->validate([
            'revision_id' => ['required', 'integer', 'min:1'],
            'acknowledged' => ['accepted'],
        ]);

        $workflow->receive($missionId, (int) $data['revision_id'], $request->user());

        return redirect()->route('missions.show', ['mission' => $missionId])
            ->with('status', 'رسید دریافت حکم ثبت شد.');
    }

    public function signature(Request $request, int $revisionId)
    {
        $revision = MissionRevision::query()->with('mission')->findOrFail($revisionId);
        $mission = $revision->mission;
        $userId = (int) $request->user()->id;

        abort_unless((int) $mission->current_version === (int) $revision->version, 404);
        abort_unless(
            (int) $mission->requester_id === $userId
            || (int) $revision->hr_id === $userId
            || $revision->tasks()->where('assignee_id', $userId)->whereIn('status', ['pending', 'approved'])->exists(),
            403
        );

        $path = $revision->receipt_signature_path;
        $disk = Storage::disk('signatures');
        abort_unless($revision->received_at && is_string($path) && str_starts_with($path, 'snapshots/') && $disk->exists($path), 404);
        $contents = $disk->get($path);
        abort_unless(is_string($contents), 404);
        $image = @getimagesizefromstring($contents);
        $mime = $image['mime'] ?? '';
        abort_unless(in_array($mime, ['image/png', 'image/jpeg'], true), 404);

        return response($contents, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
