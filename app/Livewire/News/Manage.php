<?php
namespace App\Livewire\News;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
class Manage extends Component
{
    use WithPagination, WithFileUploads;
    #[Locked] public ?int $editingId = null;
    public string $title = '';
    public string $summary = '';
    public string $body = '';
    public string $categoryId = '';
    public string $status = 'draft';
    public bool $isFeatured = false;
    public $image = null;
    public string $search = '';
    public string $categoryName = '';
    #[Locked] public ?int $editingCategoryId = null;
    public bool $categoryActive = true;

    private function ensureAccess(): void
    {
        abort_unless(auth()->check() && User::query()->whereKey(auth()->id())->where('can_manage_news', true)->exists(), 403);
    }
    public function mount(): void { $this->ensureAccess(); }
    public function updatedSearch(): void { $this->resetPage(); }
    public function clearEditor(): void
    {
        $this->ensureAccess();
        $this->reset('editingId', 'title', 'summary', 'body', 'categoryId', 'status', 'isFeatured', 'image');
        $this->resetValidation();
    }
    public function edit(int $id): void
    {
        $this->ensureAccess();
        $news = News::findOrFail($id);
        $this->clearEditor();
        $this->editingId = $news->id;
        $this->title = $news->title;
        $this->summary = $news->summary ?? '';
        $this->body = $news->body;
        $this->categoryId = (string) $news->category_id;
        $this->status = $news->status;
        $this->isFeatured = $news->is_featured;
    }
    public function save(): void
    {
        $this->ensureAccess();
        $this->validate([
            'title' => ['required', 'string', 'max:250'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'body' => ['required', 'string', 'max:100000'],
            'categoryId' => ['required', 'integer', Rule::exists('news_categories', 'id')],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'isFeatured' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000'],
        ]);
        $news = $this->editingId ? News::findOrFail($this->editingId) : new News;
        if ($this->status === 'published') {
            $this->validate(['categoryId' => [Rule::exists('news_categories', 'id')->where('is_active', true)]]);
        }
        $path = $this->image ? $this->image->store('news', 'public') : null;
        $news->fill([
            'title' => trim($this->title), 'summary' => $this->summary,
            'body' => $this->body, 'category_id' => (int) $this->categoryId,
            'status' => $this->status, 'is_featured' => $this->isFeatured,
            'updated_by' => auth()->id(),
        ]);
        if (! $news->exists) { $news->author_id = auth()->id(); }
        if ($path) { $news->image_path = $path; }
        if ($this->status === 'published' && ! $news->published_at) { $news->published_at = now(); }
        try { $news->save(); }
        catch (\Throwable $exception) {
            if ($path) { \Illuminate\Support\Facades\Storage::disk('public')->delete($path); }
            throw $exception;
        }
        // تصاویر قدیمی عمداً حذف نمی‌شوند تا داده‌های قبلی از بین نروند.
        $this->clearEditor();
        session()->flash('news-message', 'خبر ذخیره شد.');
    }
    public function archive(int $id): void
    {
        $this->ensureAccess();
        News::findOrFail($id)->update(['status' => 'archived', 'updated_by' => auth()->id()]);
        session()->flash('news-message', 'خبر بایگانی شد.');
    }
    public function editCategory(int $id): void
    {
        $this->ensureAccess();
        $category = NewsCategory::findOrFail($id);
        $this->editingCategoryId = $id;
        $this->categoryName = $category->name;
        $this->categoryActive = $category->is_active;
    }
    public function clearCategory(): void
    {
        $this->ensureAccess();
        $this->reset('editingCategoryId', 'categoryName', 'categoryActive');
    }
    public function saveCategory(): void
    {
        $this->ensureAccess();
        $this->validate(['categoryName' => ['required', 'string', 'max:150'], 'categoryActive' => ['boolean']]);
        $category = $this->editingCategoryId ? NewsCategory::findOrFail($this->editingCategoryId) : new NewsCategory;
        $category->fill(['name' => trim($this->categoryName), 'is_active' => $this->categoryActive])->save();
        $this->clearCategory();
        session()->flash('news-message', 'دسته‌بندی ذخیره شد.');
    }
    public function render()
    {
        $this->ensureAccess();
        return view('livewire.news.manage', [
            'items' => News::with('category')->when($this->search !== '', fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))->orderByDesc('id')->paginate(15),
            'categories' => NewsCategory::orderBy('name')->get(),
        ])->layout('components.layouts.purchase', ['title' => 'مدیریت اخبار']);
    }
}
