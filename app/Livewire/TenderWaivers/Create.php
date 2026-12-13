<?php

namespace App\Livewire\TenderWaivers;

use App\Models\TenderWaiver;
use App\Models\TenderWaiverAttachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class Create extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $waiverId = null;

    public string $title = '';
    public string $unit = '';
    public array $reasons = [];
    public string $report = '';
    public string $reviewResult = '';
    public string $supplier = '';
    public string $amount = '';
    public string $terms = '';

    public array $uploads = [];

    private const MAX_FILES = 10;

    public function mount(?int $waiverId = null): void
    {
        $this->ensureAuthenticated();

        // مسیر ایجاد درخواست جدید
        if ($waiverId === null) {
            return;
        }

        // فقط مالک درخواست امکان بازکردن آن را دارد.
        $waiver = TenderWaiver::query()
            ->where('requester_id', Auth::id())
            ->findOrFail($waiverId);

        abort_unless(
            $waiver->status === 'draft',
            403,
            'فقط پیش‌نویس قابل ویرایش است.'
        );

        $this->waiverId = (int) $waiver->id;

        $data = $waiver->draft_data ?? [];

        $this->title = (string) ($waiver->title ?? '');
        $this->unit = (string) ($data['unit'] ?? '');

        $this->reasons = array_values(
            is_array($data['reasons'] ?? null)
                ? $data['reasons']
                : []
        );

        $this->report = (string) ($data['report'] ?? '');
        $this->reviewResult = (string) ($data['review_result'] ?? '');
        $this->supplier = (string) ($data['supplier'] ?? '');
        $this->amount = (string) ($data['amount'] ?? '');
        $this->terms = (string) ($data['terms'] ?? '');
    }


    private function ensureAuthenticated(): void
    {
        abort_unless(Auth::check(), 403);
    }

    private function rules(): array
    {
        // پیش‌نویس می‌تواند ناقص باشد؛ فقط موضوع اجباری است.
        return [
            'title' => ['required', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:255'],

            'reasons' => ['array', 'max:3'],
            'reasons.*' => [
                'string',
                'distinct',
                'in:continuity,technical,other',
            ],

            'report' => ['nullable', 'string', 'max:20000'],
            'reviewResult' => ['nullable', 'string', 'max:20000'],
            'supplier' => ['nullable', 'string', 'max:255'],

            // رشته عددی برای جلوگیری از مشکلات دقت float.
            'amount' => ['nullable', 'regex:/^[0-9]{1,18}$/'],

            'terms' => ['nullable', 'string', 'max:20000'],

            'uploads' => ['array', 'max:' . self::MAX_FILES],
            'uploads.*' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            ],
        ];
    }

    private function attributes(): array
    {
        return [
            'title' => 'موضوع',
            'unit' => 'واحد درخواست‌کننده',
            'reasons' => 'دلایل پیشنهاد',
            'reasons.*' => 'دلیل پیشنهاد',
            'report' => 'گزارش توجیهی',
            'reviewResult' => 'نتیجه بررسی‌ها',
            'supplier' => 'طرف معامله',
            'amount' => 'مبلغ پیشنهادی',
            'terms' => 'سایر شرایط',
            'uploads' => 'پیوست‌ها',
            'uploads.*' => 'فایل پیوست',
        ];
    }

    private function normalizeAmount(string $value): string
    {
        $value = strtr($value, [
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);

        return str_replace(
            [',', '٬', ' '],
            '',
            trim($value)
        );
    }

    public function removePendingUpload(int $index): void
    {
        $this->ensureAuthenticated();

        if (array_key_exists($index, $this->uploads)) {
            unset($this->uploads[$index]);

            $this->uploads = array_values($this->uploads);
        }

        $this->resetValidation();
    }


    public function saveDraft(): void
    {
        $this->ensureAuthenticated();

        $this->title = trim($this->title);
        $this->amount = $this->normalizeAmount($this->amount);
        // foreach ($this->uploads as $index => $upload) {
        //     logger()->info('Tender waiver upload diagnostic', [
        //         'index' => $index,
        //         'name' => $upload->getClientOriginalName(),
        //         'extension' => $upload->getClientOriginalExtension(),
        //         'detected_mime' => $upload->getMimeType(),
        //         'guessed_extension' => $upload->guessExtension(),
        //         'size_bytes' => $upload->getSize(),
        //     ]);
        // }

        $data = $this->validate(
            $this->rules(),
            [
                'amount.regex' =>
                'مبلغ باید عدد صحیح مثبت با حداکثر ۱۸ رقم باشد.',
                'uploads.max' =>
                'حداکثر ۱۰ فایل می‌توانید انتخاب کنید.',
                'uploads.*.max' =>
                'حجم هر فایل نباید بیشتر از ۱۰ مگابایت باشد.',
                'uploads.*.mimes' =>
                'فرمت فایل مجاز نیست.',
            ],
            $this->attributes()
        );

        $storedPaths = [];

        try {
            $waiverId = DB::transaction(function () use (
                $data,
                &$storedPaths
            ) {
                if ($this->waiverId !== null) {
                    $waiver = TenderWaiver::query()
                        ->where('requester_id', Auth::id())
                        ->lockForUpdate()
                        ->findOrFail($this->waiverId);

                    abort_unless(
                        $waiver->status === 'draft',
                        403,
                        'فقط پیش‌نویس قابل ویرایش است.'
                    );
                } else {
                    $waiver = new TenderWaiver();
                    $waiver->requester_id = (int) Auth::id();
                    $waiver->status = 'draft';
                    $waiver->current_version = 0;
                }

                $existingCount = $waiver->exists
                    ? $waiver->attachments()->count()
                    : 0;

                if (
                    $existingCount + count($this->uploads)
                    > self::MAX_FILES
                ) {
                    throw ValidationException::withMessages([
                        'uploads' =>
                        'مجموع پیوست‌های درخواست نباید بیشتر از ۱۰ فایل باشد.',
                    ]);
                }

                // مدل guarded است؛ انتساب‌ها صریح هستند.
                $waiver->title = $data['title'];
                $waiver->draft_data = [
                    'unit' => $data['unit'],
                    'reasons' => array_values($data['reasons']),
                    'report' => $data['report'],
                    'review_result' => $data['reviewResult'],
                    'supplier' => $data['supplier'],
                    'amount' => $data['amount'],
                    'terms' => $data['terms'],
                ];
                $waiver->save();

                foreach ($this->uploads as $upload) {
                    $hash = hash_file(
                        'sha256',
                        $upload->getRealPath()
                    );

                    if ($hash === false) {
                        throw new \RuntimeException(
                            'محاسبه هش فایل ناموفق بود.'
                        );
                    }

                    $path = $upload->store(
                        'tender-waivers/' . $waiver->id,
                        'local'
                    );

                    if (! is_string($path) || $path === '') {
                        throw new \RuntimeException(
                            'ذخیره فایل ناموفق بود.'
                        );
                    }

                    // در صورت شکست تراکنش، فایل‌های جدید پاک می‌شوند.
                    $storedPaths[] = $path;

                    $originalName = basename(str_replace(
                        '\\',
                        '/',
                        $upload->getClientOriginalName()
                    ));

                    $attachment = new TenderWaiverAttachment();
                    $attachment->tender_waiver_id = $waiver->id;
                    $attachment->uploaded_by = (int) Auth::id();
                    $attachment->disk = 'local';
                    $attachment->path = $path;
                    $attachment->original_name =
                        mb_substr($originalName, 0, 255);
                    $attachment->mime_type =
                        $upload->getMimeType()
                        ?: 'application/octet-stream';
                    $attachment->size_bytes = $upload->getSize();
                    $attachment->sha256 = $hash;
                    $attachment->save();
                }

                return (int) $waiver->id;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                try {
                    Storage::disk('local')->delete($path);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            throw $exception;
        }

        $isFirstSave = $this->waiverId === null;

        $this->waiverId = $waiverId;

        $this->reset('uploads');
        $this->resetValidation();

        session()->flash(
            'status',
            $isFirstSave
                ? "پیش‌نویس شماره {$waiverId} با موفقیت ذخیره شد."
                : "تغییرات پیش‌نویس شماره {$waiverId} ذخیره شد."
        );

        // پس از ایجاد یا ویرایش، به فهرست درخواست‌های کاربر برمی‌گردیم.
        $this->redirectRoute('tender-waivers.index');
    }

    public function render()
    {
        $this->ensureAuthenticated();

        $savedAttachments = [];

        if ($this->waiverId !== null) {
            $waiver = TenderWaiver::query()
                ->where('requester_id', Auth::id())
                ->findOrFail($this->waiverId);

            $savedAttachments = $waiver->attachments()
                ->orderBy('id')
                ->get(['id', 'original_name', 'size_bytes']);
        }

        return view('livewire.tender-waivers.create', [
            'savedAttachments' => $savedAttachments,
        ])
            ->layout('components.layouts.purchase')
            ->title(
                $this->waiverId !== null
                    ? 'ویرایش پیش‌نویس ترک تشریفات'
                    : 'ثبت درخواست ترک تشریفات'
            );
    }
}
