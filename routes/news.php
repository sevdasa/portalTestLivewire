<?php

use Illuminate\Support\Facades\Route;

// مسیر news.preview فعلی را در web.php حفظ کنید.
Route::middleware('auth')->group(function () {
    Route::get('/news', \App\Livewire\News\Index::class)->name('news.index');
    Route::get('/news/{news}', \App\Livewire\News\PublishedShow::class)
        ->whereNumber('news')->name('news.show');
    Route::get('/manage/news', \App\Livewire\News\Manage::class)
        ->middleware(\App\Http\Middleware\EnsureCanManageNews::class)
        ->name('news.manage');
});
