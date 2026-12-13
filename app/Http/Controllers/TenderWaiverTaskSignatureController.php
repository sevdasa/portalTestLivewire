<?php

namespace App\Http\Controllers;

use App\Models\TenderWaiverRevision;
use App\Services\TenderWaiverRevisionAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TenderWaiverTaskSignatureController extends Controller
{
    public function __invoke(
        Request $request,
        int $revisionId,
        int $taskId,
    ): StreamedResponse {
        $user = $request->user();

        abort_unless($user !== null, 403);

        $revision = TenderWaiverRevision::query()
            ->with('waiver')
            ->findOrFail($revisionId);

        // همان مجوزی که برای مشاهده صفحه نسخه استفاده می‌شود.
        app(TenderWaiverRevisionAccess::class)->authorize(
            $revision,
            $user
        );

        /*
         * وظیفه باید متعلق به همین نسخه باشد.
         * شناسه وظیفه به تنهایی مبنای دریافت تصویر نیست.
         */
        $task = $revision->tasks()
            ->whereKey($taskId)
            ->where('status', 'approved')
            ->firstOrFail();

        $path = $task->actor_signature_path;

        abort_unless(
            is_string($path) && trim($path) !== '',
            404,
            'برای این تأیید، تصویر امضا ثبت نشده است.'
        );

        $disk = Storage::disk('signatures');

        abort_unless(
            $disk->exists($path),
            404,
            'تصویر امضا در دسترس نیست.'
        );

        $mimeType = $disk->mimeType($path);

        abort_unless(
            in_array($mimeType, ['image/png', 'image/jpeg'], true),
            404
        );

        $extension = $mimeType === 'image/png' ? 'png' : 'jpg';

        /*
         * تصویر فقط از مسیر خصوصی و بعد از احراز مجوز ارسال می‌شود.
         * مسیر امضای فعلی پروفایل در اینجا استفاده نمی‌شود.
         */
        return $disk->response(
            $path,
            "signature-{$task->id}.{$extension}",
            [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }
}
