<?php

namespace App\Livewire\PortalMessages;

use App\Enums\AnnouncementPublisherUnit;
use App\Enums\OccasionMessageType;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

abstract class Manage extends Component
{
    use WithPagination;

    protected const ANNOUNCEMENTS = false;

    #[Locked]
    public ?int $editingId = null;

    public string $title = '';
    public string $body = '';
    public string $kind = '';
    public string $status = 'draft';
    public ?string $publishedAt = null;
    public ?string $expiresAt = null;
    public ?string $publishedTime = null;
    public ?string $expiresTime = null;

    private function jalaliFormatter(): \IntlDateFormatter
    {
        $formatter = new \IntlDateFormatter(
            'fa_IR@calendar=persian;numbers=latn',
            \IntlDateFormatter::NONE,
            \IntlDateFormatter::NONE,
            'Asia/Tehran',
            \IntlDateFormatter::TRADITIONAL,
            'yyyy/MM/dd HH:mm',
        );
        $formatter->setLenient(false);

        return $formatter;
    }

    private function parseSchedule(?string $date, ?string $time, string $field): ?Carbon
    {
        if (blank($date) && blank($time)) {
            return null;
        }

        $date = strtr(trim($date ?? ''), array_combine(
            preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
            str_split('01234567890123456789'),
        ));
        $value = $date . ' ' . ($time ?: '00:00');
        $formatter = $this->jalaliFormatter();
        $timestamp = preg_match('~^[0-9]{4}/[0-9]{2}/[0-9]{2} [0-9]{2}:[0-9]{2}$~D', $value)
            ? $formatter->parse($value) : false;

        if ($timestamp === false || $formatter->format($timestamp) !== $value) {
            throw ValidationException::withMessages([$field => 'تاریخ شمسی معتبر را انتخاب کنید.']);
        }

        return Carbon::createFromTimestamp($timestamp, config('app.timezone', 'UTC'));
    }

    private function scheduleInputs(?string $value): array
    {
        if (blank($value)) {
            return [null, null];
        }

        $dateTime = Carbon::parse($value);
        $formatter = $this->jalaliFormatter();

        $formatter->setPattern('yyyy/MM/dd');
        $date = $formatter->format($dateTime);

        $formatter->setPattern('HH:mm');
        $time = $formatter->format($dateTime);

        return [$date, $time];
    }

    private function ensureAccess(): void
    {
        abort_unless(auth()->check() && User::query()->whereKey(auth()->id())
            ->where('can_manage_news', true)->exists(), 403);
    }

    private function records()
    {
        return DB::table(static::ANNOUNCEMENTS ? 'announcements' : 'occasion_messages')
            ->whereNull('deleted_at');
    }

    private function kindColumn(): string
    {
        return static::ANNOUNCEMENTS ? 'publisher_unit' : 'type';
    }

    private function options(): array
    {
        return static::ANNOUNCEMENTS
            ? AnnouncementPublisherUnit::options()
            : OccasionMessageType::options();
    }


    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:250'],
            'body' => ['required', 'string', 'max:20000'],
            'kind' => ['required', static::ANNOUNCEMENTS
                ? Rule::enum(AnnouncementPublisherUnit::class) : Rule::in(array_keys($this->options()))],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'publishedAt' => ['nullable', 'string', 'max:10'],
            'publishedTime' => ['nullable', 'date_format:H:i'],
            'expiresAt' => ['nullable', 'string', 'max:10'],
            'expiresTime' => ['nullable', 'date_format:H:i'],

        ];
    }

    public function edit(int $id): void
    {
        $this->ensureAccess();
        $item = $this->records()->where('id', $id)->first();
        abort_if($item === null, 404);

        $this->resetValidation();
        $this->editingId = $id;
        $this->title = $item->title;
        $this->body = $item->body;
        $this->kind = $item->{$this->kindColumn()};
        $this->status = $item->status;
        [$this->publishedAt, $this->publishedTime] = $this->scheduleInputs($item->published_at);
        [$this->expiresAt, $this->expiresTime] = $this->scheduleInputs($item->expires_at);
    }

    public function clearForm(): void
    {
        $this->ensureAccess();
        // $this->reset('editingId', 'title', 'body', 'kind', 'status', 'publishedAt', 'expiresAt');
        $this->reset('editingId', 'title', 'body', 'kind', 'status', 'publishedAt', 'expiresAt', 'publishedTime', 'expiresTime');

        $this->resetValidation();
    }

    public function save(): void
    {
        $this->ensureAccess();
        $this->title = trim($this->title);
        $this->body = trim($this->body);
        $data = $this->validate();
        $now = now();
        $start = $this->parseSchedule($data['publishedAt'] ?? null, $data['publishedTime'] ?? null, 'publishedAt');
        $end = $this->parseSchedule($data['expiresAt'] ?? null, $data['expiresTime'] ?? null, 'expiresAt');

        if ($data['status'] === 'published' && $start === null) {
            $start = $now->copy()->startOfMinute();
        }
        if ($end !== null && $start !== null && $end->lte($start)) {
            throw ValidationException::withMessages(['expiresAt' => 'پایان نمایش باید بعد از زمان انتشار باشد.']);
        }

        $values = [
            'title' => $data['title'],
            'body' => $data['body'],
            $this->kindColumn() => $data['kind'],
            'status' => $data['status'],
            'published_at' => $start,
            'expires_at' => $end,
            'updated_at' => $now,
        ];
        if ($this->editingId === null) {
            DB::table(static::ANNOUNCEMENTS ? 'announcements' : 'occasion_messages')->insert($values + [
                'author_id' => auth()->id(),
                'created_at' => $now,
            ]);
        } else {
            abort_unless($this->records()->where('id', $this->editingId)
                ->update($values + ['updated_by' => auth()->id()]), 404);
        }

        $this->clearForm();
        $this->resetPage();
        session()->flash('portalMessageSaved', 'ذخیره شد.');
        if (static::ANNOUNCEMENTS) {
            $this->dispatch('announcements-updated');
        }
    }

    public function render()
    {
        $this->ensureAccess();
        $heading = static::ANNOUNCEMENTS ? 'مدیریت اطلاعیه‌ها' : 'مدیریت تبریک و تسلیت';

        return view('livewire.portal-messages.manage', [
            'heading' => $heading,
            'kindLabel' => static::ANNOUNCEMENTS ? 'واحد منتشرکننده' : 'نوع پیام',
            'options' => $this->options(),
            'kindColumn' => $this->kindColumn(),
            'items' => $this->records()->orderByDesc('id')->paginate(15),
        ])->layout('components.layouts.purchase', ['title' => $heading]);
    }
}
