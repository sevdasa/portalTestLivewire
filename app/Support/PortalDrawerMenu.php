<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

final class PortalDrawerMenu
{
    public function groups(User $user): array
    {
        $groups = config('portal_drawer', []);

        $options = [
            ['مدیریت اخبار', 'news.manage', 'can_manage_news'],
            ['مدیریت اطلاعیه‌ها', 'announcements.manage', 'can_manage_news'],
            ['مدیریت تبریک و تسلیت', 'occasion-messages.manage', 'can_manage_news'],
            ['تنظیمات مأموریت', 'missions.settings', 'can_manage_mission_settings'],
            ['تنظیمات ترک تشریفات', 'tender-waivers.settings', 'can_manage_tender_waiver_settings'],
        ];

        $items = [];

        foreach ($options as [$title, $route, $permission]) {
            if ($user->{$permission} && Route::has($route)) {
                $items[] = ['title' => $title, 'route' => $route];
            }
        }

        if ($items !== []) {
            $groups[] = ['title' => 'مدیریت', 'items' => $items];
        }

        return $groups;
    }
}
