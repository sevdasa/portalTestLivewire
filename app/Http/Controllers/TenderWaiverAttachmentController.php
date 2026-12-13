<?php

namespace App\Http\Controllers;

use App\Models\TenderWaiverRevision;
use App\Services\TenderWaiverRevisionAccess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TenderWaiverAttachmentController extends Controller
{
    public function __invoke(
        int $revisionId,
        int $attachmentId,
        TenderWaiverRevisionAccess $access,
    ) {
        abort_unless(Auth::check(), 403);

        $revision = TenderWaiverRevision::query()
            ->with('waiver')
            ->findOrFail($revisionId);

        $access->authorize($revision, Auth::user());

        /*
         * فایل باید عضو همین نسخه باشد.
         * دانستن شناسه یک پیوست دیگر کافی نیست.
         */
        $attachment = $revision->attachments()
            ->withTrashed()
            ->where(
                'tender_waiver_attachments.id',
                $attachmentId
            )
            ->firstOrFail();

        $disk = Storage::disk($attachment->disk);

        abort_unless(
            $disk->exists($attachment->path),
            404,
            'فایل پیوست در فضای ذخیره‌سازی موجود نیست.'
        );

        return $disk->download(
            $attachment->path,
            $attachment->original_name,
            [
                'Content-Type' => 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
}
