<?php

use App\Http\Middleware\EnsureCanManageNews;
use App\Livewire\PortalMessages\Announcements;
use App\Livewire\PortalMessages\Occasions;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureCanManageNews::class])->group(function () {
    Route::livewire('/manage/announcements', Announcements::class)
        ->name('announcements.manage');

    Route::livewire('/manage/occasion-messages', Occasions::class)
        ->name('occasion-messages.manage');
});
