<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class Signature extends Component
{
    use WithFileUploads;

    public $signature;



    public function save(): void
    {
        $this->validate(
            [
                'signature' => [
                    'required',
                    'image',
                    'mimes:png,jpg,jpeg',
                    'max:1024',
                    'dimensions:min_width=50,min_height=20,max_width=3000,max_height=3000',
                ],
            ],
            [
                'signature.required' => 'تصویر امضای خود را انتخاب کنید.',
                'signature.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
                'signature.mimes' => 'فقط تصویر PNG یا JPG مجاز است.',
                'signature.max' => 'حجم تصویر نباید بیشتر از یک مگابایت باشد.',
                'signature.dimensions' =>
                'ابعاد تصویر باید حداقل ۵۰ در ۲۰ و حداکثر ۳۰۰۰ در ۳۰۰۰ پیکسل باشد.',
            ]
        );

        $path = null;

        try {
            // نام فایل توسط سامانه تولید می‌شود؛ فایل قبلی بازنویسی نمی‌شود.
            $path = $this->signature->store(
                'users/' . Auth::id(),
                'signatures'
            );

            if (! is_string($path) || $path === '') {
                throw new \RuntimeException('Signature storage failed.');
            }

            DB::transaction(function () use ($path) {
                $user = User::query()
                    ->lockForUpdate()
                    ->findOrFail(Auth::id());

                $user->signature_path = $path;
                $user->signature_updated_at = now();
                $user->save();
            });
        } catch (Throwable $exception) {
            // فایل جدیدِ ثبت‌نشده پاک می‌شود؛ فایل‌های قدیمی حفظ می‌شوند.
            if (is_string($path) && $path !== '') {
                try {
                    Storage::disk('signatures')->delete($path);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            report($exception);

            $this->addError(
                'signature',
                'ذخیره امضا انجام نشد. لطفاً دوباره تلاش کنید.'
            );

            return;
        }

        $this->reset('signature');

        session()->flash('success', 'امضای شما ذخیره شد.');
    }

    public function render()
{
    $user = User::query()->findOrFail(Auth::id());

    return view('livewire.profile.signature', [
        'hasSignature' => filled($user->signature_path),
        'signatureUpdatedAt' => $user->signature_updated_at,
    ])
        ->layout('components.layouts.purchase')
        ->title('امضای من');
}

}
