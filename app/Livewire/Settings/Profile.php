<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use App\Services\ActiveDirectory;

#[Layout('components.layouts.purchase')]

class Profile extends Component
{
    use WithFileUploads;
    public string $currentTab = 'profile';

    public string $name = '';
    public string $email = '';
    public string $birthYear = '';
    public string $birthMonth = '';
    public string $birthDay = '';
    public $avatar;
    public ?string $currentAvatar = '';
    public $current_password = '';
    public $password = '';
    public $password_confirmation = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $birthday = strtr(trim((string) $user->birthday), array_combine(
            mb_str_split('۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩'),
            str_split('01234567890123456789'),
        ));

        if (preg_match('~\A[0-9]{4}/[0-9]{2}/[0-9]{2}\z~', $birthday)) {
            [$this->birthYear, $this->birthMonth, $this->birthDay] = explode('/', $birthday);
        }
        $this->currentAvatar = $user->avatar;
    }

    public function updatePassword(ActiveDirectory $ad): void
    {
        $user = Auth::user();

        abort_unless($user, 403);

        if (blank($user->ad_guid)) {
            $this->reset('current_password', 'password', 'password_confirmation');
            $this->addError('current_password', 'این حساب به Active Directory متصل نیست.');
            return;
        }

        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string'],
                'password' => ['required', 'string', 'confirmed'],
            ]);

            $ad->changePassword(
                $user->ad_guid,
                $validated['current_password'],
                $validated['password'],
            );
        } catch (\RuntimeException $e) {
            $this->addError('current_password', 'ارتباط با AD یا شناسایی حساب انجام نشد.');
            return;
        } finally {
            $this->reset('current_password', 'password', 'password_confirmation');
        }

        session()->flash('status', 'password-updated');
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $this->resetValidation('birthday');

        $this->validate([
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $birthday = null;

        if ([$this->birthYear, $this->birthMonth, $this->birthDay] !== ['', '', '']) {
            $candidate = "{$this->birthYear}/{$this->birthMonth}/{$this->birthDay}";
            $formatter = $this->birthdayFormatter();

            $timestamp = preg_match('~\A[0-9]{4}/[0-9]{2}/[0-9]{2}\z~', $candidate)
                ? $formatter->parse($candidate)
                : false;

            if ($timestamp === false || $formatter->format($timestamp) !== $candidate) {
                $this->addError('birthday', 'سال، ماه و روز تولد را کامل و معتبر انتخاب کنید.');

                return;
            }

            $today = $formatter->format(now('Asia/Tehran'));

            if ($today !== false && $candidate > $today) {
                $this->addError('birthday', 'تاریخ تولد نمی‌تواند بعد از امروز باشد.');

                return;
            }

            $birthday = $candidate;
        }

        $oldAvatar = $user->avatar;
        $newAvatar = null;

        if ($this->avatar) {
            $newAvatar = $this->avatar->store('avatars', 'public');

            if (! $newAvatar) {
                $this->addError('avatar', 'ذخیرهٔ عکس انجام نشد. دوباره تلاش کنید.');

                return;
            }

            $user->avatar = $newAvatar;
        }

        $user->birthday = $birthday;
        $user->saveOrFail();

        if ($newAvatar && $oldAvatar && $oldAvatar !== $newAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        $this->currentAvatar = $user->avatar;
        $this->avatar = null;

        session()->flash('status', 'profile-updated');
        $this->dispatch('profile-updated', name: $user->name);
    }

    private function birthdayFormatter(): \IntlDateFormatter
    {
        $formatter = new \IntlDateFormatter(
            'fa_IR@calendar=persian;numbers=latn',
            \IntlDateFormatter::NONE,
            \IntlDateFormatter::NONE,
            'Asia/Tehran',
            \IntlDateFormatter::TRADITIONAL,
            'yyyy/MM/dd',
        );

        $formatter->setLenient(false);

        return $formatter;
    }

    private function birthdayDayCount(): int
    {
        $month = (int) $this->birthMonth;

        if ($month < 7) {
            return 31;
        }

        if ($month < 12) {
            return 30;
        }

        if (! preg_match('~\A[0-9]{4}\z~', $this->birthYear)) {
            return 29;
        }

        $formatter = $this->birthdayFormatter();
        $lastDay = "{$this->birthYear}/12/30";
        $timestamp = $formatter->parse($lastDay);

        return $timestamp !== false && $formatter->format($timestamp) === $lastDay
            ? 30
            : 29;
    }

    public function updated(string $property): void
    {
        if (
            in_array($property, ['birthYear', 'birthMonth'], true)
            && (int) $this->birthDay > $this->birthdayDayCount()
        ) {
            $this->birthDay = '';
        }
    }

    public function render()
    {
        $today = $this->birthdayFormatter()->format(now('Asia/Tehran'));
        $currentYear = (int) substr($today, 0, 4);

        $savedYear = (int) $this->birthYear;
        $firstYear = $savedYear >= 1000 && $savedYear < 1250
            ? $savedYear
            : 1250;

        return view('livewire.settings.profile', [
            'birthYears' => range($currentYear, $firstYear),
            'birthMonths' => [
                'فروردین',
                'اردیبهشت',
                'خرداد',
                'تیر',
                'مرداد',
                'شهریور',
                'مهر',
                'آبان',
                'آذر',
                'دی',
                'بهمن',
                'اسفند',
            ],
            'birthDays' => range(1, $this->birthdayDayCount()),
        ]);
    }
}
