<?php

namespace App\Http\Controllers;

use App\Models\TenderWaiverRevision;
use App\Services\TenderWaiverRevisionAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TenderWaiverRequesterSignatureController extends Controller
{
    public function __invoke(
        Request $request,
        int $revisionId,
    ): StreamedResponse {
        $user = $request->user();

        abort_unless($user !== null, 403);

        $revision = TenderWaiverRevision::query()
            ->with('waiver')
            ->findOrFail($revisionId);

        app(TenderWaiverRevisionAccess::class)->authorize(
            $revision,
            $user
        );

        $path = $revision->requester_signature_path;

        abort_unless(
            is_string($path) && trim($path) !== '',
            404,
            'برای این نسخه، امضای درخواست‌کننده ثبت نشده است.'
        );

        $disk = Storage::disk('signatures');

        abort_unless(
            $disk->exists($path),
            404,
            'تصویر امضا در دسترس نیست.'
        );

        $mime = $disk->mimeType($path);

        abort_unless(
            in_array($mime, ['image/png', 'image/jpeg'], true),
            404
        );

        $extension = $mime === 'image/png' ? 'png' : 'jpg';

        return $disk->response(
            $path,
            "requester-signature-{$revision->id}.{$extension}",
            [
                'Content-Type' => $mime,
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }
}
