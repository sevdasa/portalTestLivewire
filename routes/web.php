<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\PurchaseRequests\Create;
use App\Livewire\News\Show as NewsShow;
use App\Livewire\Settings\Profile;

// Route::view('/', 'welcome')->name('home');
Route::get('/', \App\Http\Controllers\PortalHomeController::class)->name('home');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});
Route::get('/purchase-requests/create', Create::class)->middleware('auth')
    ->name('purchase-requests.create');
Route::middleware('guest')->group(function () {
    Route::get('/login', [
        \App\Http\Controllers\AdLoginController::class,
        'show',
    ])->name('login');

    Route::post('/login', [
        \App\Http\Controllers\AdLoginController::class,
        'store',
    ])->middleware('throttle:10,1')->name('ad.login.store');
});

Route::post('/logout', [
    \App\Http\Controllers\AdLoginController::class,
    'destroy',
])->middleware('auth')->name('logout');

Route::get(
    '/purchase-requests/inbox',
    \App\Livewire\PurchaseRequests\Inbox::class
)->middleware('auth')->name('purchase-requests.inbox');

Route::get(
    '/purchase-requests/mine',
    \App\Livewire\PurchaseRequests\MyRequests::class
)->middleware('auth')->name('purchase-requests.mine');
Route::get(
    '/purchase-requests/{requestId}/edit',
    \App\Livewire\PurchaseRequests\Edit::class
)
    ->whereNumber('requestId')
    ->middleware('auth')
    ->name('purchase-requests.edit');
Route::get(
    '/purchase-requests/alerts',
    \App\Livewire\PurchaseRequests\Alerts::class
)->middleware('auth')->name('purchase-requests.alerts');

Route::get('/news/preview', NewsShow::class)
    ->name('news.preview');

Route::get(
    '/tender-waivers/create',
    \App\Livewire\TenderWaivers\Create::class
)
    ->middleware('auth')
    ->name('tender-waivers.create');

Route::get(
    '/tender-waivers/{waiverId}/edit',
    \App\Livewire\TenderWaivers\Create::class
)
    ->middleware('auth')
    ->whereNumber('waiverId')
    ->name('tender-waivers.edit');

Route::get(
    '/tender-waivers',
    \App\Livewire\TenderWaivers\Index::class
)
    ->middleware('auth')
    ->name('tender-waivers.index');
Route::get(
    '/tender-waivers/inbox',
    \App\Livewire\TenderWaivers\Inbox::class
)
    ->middleware('auth')
    ->name('tender-waivers.inbox');

Route::get(
    '/tender-waivers/revisions/{revisionId}',
    \App\Livewire\TenderWaivers\Show::class
)
    ->middleware('auth')
    ->whereNumber('revisionId')
    ->name('tender-waivers.show');

Route::get(
    '/tender-waivers/revisions/{revisionId}/attachments/{attachmentId}',
    \App\Http\Controllers\TenderWaiverAttachmentController::class
)
    ->middleware('auth')
    ->whereNumber('revisionId')
    ->whereNumber('attachmentId')
    ->name('tender-waivers.attachments.download');

Route::middleware('auth')->group(function () {
    Route::get(
        '/profile/signature',
        \App\Livewire\Profile\Signature::class
    )->name('profile.signature');

    Route::get(
        '/profile/signature/image',
        \App\Http\Controllers\ProfileSignatureController::class
    )->name('profile.signature.image');
});

Route::get(
    '/tender-waivers/revisions/{revisionId}/tasks/{taskId}/signature',
    \App\Http\Controllers\TenderWaiverTaskSignatureController::class
)
    ->middleware('auth')
    ->whereNumber('revisionId')
    ->whereNumber('taskId')
    ->name('tender-waivers.tasks.signature');


Route::get(
    '/tender-waivers/revisions/{revisionId}/requester-signature',
    \App\Http\Controllers\TenderWaiverRequesterSignatureController::class
)
    ->middleware('auth')
    ->whereNumber('revisionId')
    ->name('tender-waivers.revisions.requester-signature');
Route::get(
    '/missions/settings',
    \App\Livewire\Settings\MissionSettings::class
)
    ->middleware('auth')
    ->name('missions.settings');
Route::middleware('auth')->group(function () {
    Route::get(
        '/missions/create',
        \App\Livewire\Missions\Form::class
    )->name('missions.create');

    Route::get(
        '/missions/{mission}/edit',
        \App\Livewire\Missions\Form::class
    )
        ->whereNumber('mission')
        ->name('missions.edit');
});
Route::get(
    '/missions',
    \App\Livewire\Missions\Index::class
)
    ->middleware('auth')
    ->name('missions.index');

Route::get(
    '/missions/{mission}',
    \App\Livewire\Missions\Show::class
)
    ->middleware('auth')
    ->whereNumber('mission')
    ->name('missions.show');

Route::get(
    '/missions/inbox',
    \App\Livewire\Missions\Inbox::class
)
    ->middleware('auth')
    ->name('missions.inbox');
Route::get(
    '/missions/revisions/{revisionId}/requester-signature',
    \App\Http\Controllers\MissionRequesterSignatureController::class
)
    ->middleware('auth')
    ->whereNumber('revisionId')
    ->name('missions.requester-signature');
Route::get(
    '/missions/revisions/{revisionId}/signature/{kind}/{taskId}',
    \App\Http\Controllers\MissionTaskSignatureController::class
)
    ->middleware('auth')
    ->whereNumber(['revisionId', 'taskId'])
    ->where('kind', 'task')
    ->name('missions.signature');
Route::post('/missions/{missionId}/receive', [
    \App\Http\Controllers\MissionReceiptController::class, 'store',
])->whereNumber('missionId')->name('missions.receive');

Route::get('/missions/revisions/{revisionId}/receipt-signature', [
    \App\Http\Controllers\MissionReceiptController::class, 'signature',
])->whereNumber('revisionId')->name('missions.receipt-signature');


Route::middleware(['auth'])->group(function () {
    Route::get('/settings/profile', Profile::class)->name('settings.profile');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/news.php';
require __DIR__ . '/portal-messages.php';
