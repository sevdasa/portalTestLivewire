<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileSignatureController extends Controller
{
    public function __invoke(Request $request)
    {
        // شناسه کاربر از ورودی دریافت نمی‌شود.
        // هر کاربر فقط امضای خودش را می‌بیند.
        $user = User::query()
            ->findOrFail($request->user()->getAuthIdentifier());

        $path = $user->signature_path;

        abort_if(blank($path), 404, 'امضایی ثبت نشده است.');

        $disk = Storage::disk('signatures');

        abort_unless(
            $disk->exists($path),
            404,
            'فایل امضا پیدا نشد.'
        );

        return $disk->response(
            $path,
            null,
            [
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }
}
