<div class="tw-create" dir="rtl">
    {{-- @include('livewire.tender-waivers.partials.form-styles') --}}

    <section class="tw-toolbar">
        <h1>
            {{ $waiverId !== null ? 'ویرایش پیش‌نویس ترک تشریفات' : 'ثبت درخواست ترک تشریفات' }}
        </h1>
        <a href="{{ route('tender-waivers.index') }}" style="display: inline-block; margin-top: 8px; color: #334155;">
            بازگشت به درخواست‌های من
        </a>

        <p class="tw-muted">
            اطلاعات این فرم به‌صورت پیش‌نویس ذخیره می‌شود
            و هنوز وارد گردش تأیید نمی‌شود.
        </p>

        @if ($waiverId)
            <p>
                شماره پیش‌نویس:
                <strong>{{ $waiverId }}</strong>
            </p>
        @endif
    </section>

    @if (session()->has('status'))
        <div class="tw-alert tw-success" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <ul class="tw-alert tw-danger tw-errors" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form wire:submit="saveDraft" x-data="{
        uploading: false,
        uploadFailed: false,
        progress: 0
    }"
        x-on:livewire-upload-start="
            uploading = true;
            uploadFailed = false;
            progress = 0;
        "
        x-on:livewire-upload-progress="
            progress = $event.detail.progress;
        "
        x-on:livewire-upload-finish="
            uploading = false;
            uploadFailed = false;
            progress = 100;
            $refs.fileInput.value = '';
        "
        x-on:livewire-upload-error="
            uploading = false;
            uploadFailed = true;
            progress = 0;
            $refs.fileInput.value = '';
        "
        x-on:livewire-upload-cancel="
            uploading = false;
            progress = 0;
            $refs.fileInput.value = '';
        ">
        <div class="tw-sheet">
            @include('livewire.tender-waivers.partials.form-fields', ['editable' => true])

            <div class="tw-row">
                <h2>پیوست‌ها — اختیاری</h2>

                <div class="tw-upload-box">
                    <input id="tw-uploads" x-ref="fileInput" type="file" wire:model="uploads" multiple
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" style="display: none;">

                    <button type="button" class="tw-select-files" x-on:click="$refs.fileInput.click()"
                        x-bind:disabled="uploading" wire:loading.attr="disabled"
                        wire:target="saveDraft,removePendingUpload">
                        انتخاب فایل‌ها
                    </button>

                    <p class="tw-muted">
                        حداکثر ۱۰ فایل، هر فایل تا ۱۰ مگابایت.
                    </p>

                    <p class="tw-muted">
                        فرمت‌های مجاز: PDF، تصویر JPG و PNG،
                        فایل Word و Excel.
                    </p>

                    <p class="tw-muted">
                        فایل‌های هر نوبت را هم‌زمان انتخاب کنید.
                        برای افزودن نوبت بعد، ابتدا پیش‌نویس را ذخیره کنید.
                    </p>
                </div>

                {{-- وضعیت بارگذاری --}}
                <div x-cloak x-show="uploading" class="tw-alert tw-info" role="status" aria-live="polite">
                    <div>
                        در حال بارگذاری فایل‌ها...
                        <span x-text="progress"></span>٪
                    </div>

                    <div class="tw-progress" aria-hidden="true">
                        <div class="tw-progress-bar" x-bind:style="{ width: progress + '%' }"></div>
                    </div>

                    <p style="margin: 8px 0 0;">
                        لطفاً تا پایان بارگذاری، صفحه را نبندید
                        و پیش‌نویس را ذخیره نکنید.
                    </p>
                </div>

                {{-- خطای انتقال فایل به سرور --}}
                <div x-cloak x-show="uploadFailed" class="tw-alert tw-danger" role="alert">
                    <strong>بارگذاری فایل‌ها انجام نشد.</strong>

                    <div>
                        فایل‌های این نوبت به درخواست اضافه نشدند.
                        ممکن است حجم فایل‌ها از محدودیت سرور بیشتر باشد.
                    </div>

                    <div>
                        فایل‌های کمتر یا کم‌حجم‌تر انتخاب کنید
                        و دوباره تلاش کنید.
                    </div>
                </div>

                {{-- فایل‌های موقت --}}
                @if (count($uploads) > 0)
                    <p class="tw-muted">
                        فایل‌های زیر بارگذاری شده‌اند؛
                        برای ثبت نهایی آن‌ها «ذخیره پیش‌نویس» را بزنید.
                    </p>
                @endif

                @foreach ($uploads as $index => $upload)
                    <div class="tw-file"
                        wire:key="pending-file-{{ $index }}-{{ md5($upload->getFilename()) }}">
                        <div class="tw-file-name">
                            <span dir="auto">
                                {{ $upload->getClientOriginalName() }}
                            </span>

                            <span class="tw-file-status">
                                آماده ثبت — هنوز ذخیره نشده
                            </span>
                        </div>

                        <button type="button" class="tw-remove"
                            wire:click="removePendingUpload({{ $index }})" wire:loading.attr="disabled"
                            wire:target="removePendingUpload,saveDraft" x-bind:disabled="uploading">
                            حذف از انتخاب
                        </button>
                    </div>
                @endforeach

                {{-- پیوست‌های ثبت‌شده --}}
                @foreach ($savedAttachments as $attachment)
                    <div class="tw-file" wire:key="saved-file-{{ $attachment->id }}">
                        <div class="tw-file-name">
                            <span dir="auto">
                                {{ $attachment->original_name }}
                            </span>

                            <span class="tw-file-status saved">
                                ذخیره شده
                            </span>
                        </div>
                    </div>
                @endforeach

                {{-- حالت خالی؛ فقط زمانی که خطا یا آپلود نداریم --}}
                @if (count($uploads) === 0 && count($savedAttachments) === 0)
                    <p class="tw-muted" x-show="!uploading && !uploadFailed">
                        هنوز پیوستی به درخواست اضافه نشده است.
                    </p>
                @endif
            </div>

            @include('livewire.tender-waivers.partials.approvals', ['editable' => true])

            <div class="tw-row">
                <button type="submit" class="tw-save" x-bind:disabled="uploading" wire:loading.attr="disabled"
                    wire:target="saveDraft,uploads,removePendingUpload">
                    <span wire:loading.remove wire:target="saveDraft">
                        {{ $waiverId !== null ? 'ذخیره تغییرات' : 'ذخیره پیش‌نویس' }}
                    </span>

                    <span wire:loading wire:target="saveDraft">
                        در حال ذخیره...
                    </span>
                </button>

                <p x-cloak x-show="uploading" class="tw-muted">
                    ذخیره پس از پایان بارگذاری فایل‌ها فعال می‌شود.
                </p>
            </div>
        </div>
    </form>
</div>
