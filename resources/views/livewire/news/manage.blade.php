<div>
    <section class="portal-news-page portal-news-manage" dir="rtl">
        <nav class="portal-news-breadcrumb" aria-label="مسیر صفحه">
            <a href="{{ route('home') }}" wire:navigate>صفحهٔ اصلی</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('news.index') }}" wire:navigate>اخبار</a>
            <span aria-hidden="true">/</span>
            <span>مدیریت اخبار</span>
        </nav>

        <header class="portal-news-header">
            <h1>مدیریت اخبار</h1>
        </header>

        @if (session()->has('news-message'))
            <div class="portal-news-message" role="status">
                {{ session('news-message') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="portal-news-errors" role="alert">
                <strong>لطفاً موارد زیر را بررسی کنید:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ثبت و ویرایش خبر --}}
        <section class="portal-news-panel" aria-labelledby="portal-news-editor-title">
            <h2 id="portal-news-editor-title">
                {{ $editingId ? 'ویرایش خبر' : 'ثبت خبر جدید' }}
            </h2>

            <form wire:submit="save" class="portal-news-form">
                <label class="portal-news-field">
                    <span>عنوان خبر</span>
                    <input
                        type="text"
                        wire:model="title"
                        maxlength="250"
                        required
                    >
                </label>

                <label class="portal-news-field">
                    <span>خلاصه</span>
                    <textarea
                        wire:model="summary"
                        rows="3"
                        maxlength="2000"
                    ></textarea>
                </label>

                <label class="portal-news-field">
                    <span>متن خبر</span>
                    <textarea
                        wire:model="body"
                        rows="10"
                        maxlength="100000"
                        required
                    ></textarea>
                </label>

                <label class="portal-news-field">
                    <span>دسته‌بندی</span>

                    <select wire:model="categoryId" required>
                        <option value="">انتخاب دسته‌بندی</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                                {{ $category->is_active ? '' : ' — غیرفعال' }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="portal-news-field">
                    <span>وضعیت</span>

                    <select wire:model="status">
                        <option value="draft">پیش‌نویس</option>
                        <option value="published">منتشرشده</option>
                        <option value="archived">بایگانی‌شده</option>
                    </select>
                </label>

                <label class="portal-news-check">
                    <input type="checkbox" wire:model="isFeatured">
                    <span>خبر ویژه</span>
                </label>

                <label class="portal-news-field">
                    <span>تصویر خبر — حداکثر ۴ مگابایت</span>
                    <input
                        type="file"
                        wire:model="image"
                        accept="image/jpeg,image/png,image/webp"
                    >
                </label>

                <p wire:loading wire:target="image" role="status">
                    در حال بارگذاری تصویر…
                </p>

                @if ($editingId)
                    <p class="portal-news-help">
                        اگر تصویر جدید انتخاب نکنی، تصویر قبلی حفظ می‌شود.
                    </p>
                @endif

                <div class="portal-news-actions">
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="save,image"
                    >
                        {{ $editingId ? 'ذخیرهٔ تغییرات' : 'ثبت خبر' }}
                    </button>

                    <button type="button" wire:click="clearEditor">
                        فرم جدید / انصراف از ویرایش
                    </button>
                </div>
            </form>
        </section>

        {{-- دسته‌بندی‌ها --}}
        <section class="portal-news-panel" aria-labelledby="portal-news-categories-title">
            <h2 id="portal-news-categories-title">مدیریت دسته‌بندی‌ها</h2>

            <form wire:submit="saveCategory" class="portal-news-form">
                <label class="portal-news-field">
                    <span>نام دسته‌بندی</span>
                    <input
                        type="text"
                        wire:model="categoryName"
                        maxlength="150"
                        required
                    >
                </label>

                <label class="portal-news-check">
                    <input type="checkbox" wire:model="categoryActive">
                    <span>فعال</span>
                </label>

                <div class="portal-news-actions">
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="saveCategory"
                    >
                        {{ $editingCategoryId ? 'ذخیرهٔ دسته‌بندی' : 'افزودن دسته‌بندی' }}
                    </button>

                    <button type="button" wire:click="clearCategory">
                        انصراف
                    </button>
                </div>
            </form>

            <ul class="portal-news-category-list">
                @forelse ($categories as $category)
                    <li wire:key="news-category-{{ $category->id }}">
                        <span>
                            {{ $category->name }}
                            — {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                        </span>

                        <button
                            type="button"
                            wire:click="editCategory({{ $category->id }})"
                        >
                            ویرایش
                        </button>
                    </li>
                @empty
                    <li>ابتدا یک دسته‌بندی ثبت کنید.</li>
                @endforelse
            </ul>
        </section>

        {{-- فهرست مدیریتی --}}
        <section class="portal-news-panel" aria-labelledby="portal-news-list-title">
            <h2 id="portal-news-list-title">خبرهای ثبت‌شده</h2>

            <label class="portal-news-field">
                <span>جست‌وجو در عنوان</span>
                <input
                    type="search"
                    wire:model.live.debounce.400ms="search"
                    placeholder="عنوان خبر…"
                >
            </label>

            <div class="portal-news-table-wrap">
                <table class="portal-news-table">
                    <thead>
                        <tr>
                            <th scope="col">عنوان</th>
                            <th scope="col">دسته‌بندی</th>
                            <th scope="col">وضعیت</th>
                            <th scope="col">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($items as $item)
                            <tr wire:key="manage-news-{{ $item->id }}">
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->category?->name ?? '—' }}</td>
                                <td>
                                    {{ [
                                        'draft' => 'پیش‌نویس',
                                        'published' => 'منتشرشده',
                                        'archived' => 'بایگانی‌شده',
                                    ][$item->status] ?? $item->status }}
                                </td>

                                <td>
                                    <div class="portal-news-actions">
                                        <button
                                            type="button"
                                            wire:click="edit({{ $item->id }})"
                                        >
                                            ویرایش
                                        </button>

                                        @if ($item->status === 'published' && $item->published_at?->lte(now()) && $item->category?->is_active)
                                            <a
                                                href="{{ route('news.show', ['news' => $item->id]) }}"
                                                wire:navigate
                                            >
                                                نمایش
                                            </a>
                                        @endif

                                        @if ($item->status !== 'archived')
                                            <button
                                                type="button"
                                                wire:click="archive({{ $item->id }})"
                                                wire:confirm="این خبر بایگانی شود؟"
                                                wire:loading.attr="disabled"
                                            >
                                                بایگانی
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">خبری پیدا نشد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="portal-news-pagination">
                {{ $items->links() }}
            </div>
        </section>
    </section>
</div>
