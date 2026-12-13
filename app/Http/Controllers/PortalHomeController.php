<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use IntlDateFormatter;
use App\Models\OccasionMessage;
use App\Models\User;

class PortalHomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $today = now('Asia/Tehran');

        $formatter = new IntlDateFormatter(
            'fa_IR@calendar=persian;numbers=arabext',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            'Asia/Tehran',
            IntlDateFormatter::TRADITIONAL,
            'yyyy/MM/dd'
        );

        $latestNews = collect();
        $featuredNews = collect();
        $greetings = collect();
        $now = now();

        $greetings = \Illuminate\Support\Facades\DB::table('occasion_messages')
            ->where('status', 'published')
            ->whereNull('deleted_at')
            ->where('published_at', '<=', $now)
            ->where(fn($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>', $now))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get(['type', 'body', 'published_at'])
            ->map(fn($item) => [
                'type' => \App\Enums\OccasionMessageType::tryFrom($item->type)?->label() ?? 'پیام مناسبتی',
                'text' => $item->body,
                'date' => \App\Support\JalaliDate::format($item->published_at),
            ]);

        if ($request->user()) {
            $todayJalali = $formatter->format($today);

            if ($todayJalali !== false) {
                // ارقام فارسی، عربی و انگلیسی را برای مقایسه یکسان می‌کنیم.
                $digits = array_combine(
                    mb_str_split('۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩'),
                    str_split('01234567890123456789'),
                );

                $todayMonthDay = substr(strtr($todayJalali, $digits), 5);

                foreach (
                    User::query()
                        ->select(['id', 'name', 'birthday'])
                        ->whereNotNull('birthday')
                        ->where('birthday', '<>', '')
                        ->lazyById(500, 'id') as $user
                ) {
                    $birthday = strtr(trim((string) $user->birthday), $digits);

                    if (
                        preg_match('~\A[0-9]{4}/[0-9]{2}/[0-9]{2}\z~', $birthday) !== 1
                        || substr($birthday, 5) !== $todayMonthDay
                    ) {
                        continue;
                    }

                    $greetings->push([
                        'type' => 'تبریک تولد',
                        'text' => 'تولد همکار گرامی، ' . $user->name . ' را تبریک می‌گوییم.',
                        'date' => $todayJalali,
                    ]);
                }
            }

            $published = News::published()
                ->with('category')
                ->orderByDesc('published_at')
                ->orderByDesc('id');

            $latestNews = (clone $published)->limit(6)->get();

            $featuredNews = (clone $published)
                ->where('is_featured', true)
                ->limit(3)
                ->get();

            if ($featuredNews->isEmpty()) {
                $featuredNews = $latestNews->take(3);
            }
        }

        $slideDates = $featuredNews->mapWithKeys(function (News $slide) use ($formatter) {
            $publishedAt = $slide->published_at->copy()->setTimezone('Asia/Tehran');

            return [
                $slide->id => [
                    'weekday' => $publishedAt->locale('fa')->translatedFormat('l'),
                    'date' => $formatter->format($publishedAt) ?: '—',
                ],
            ];
        });
        $news = News::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get()
            ->map(
                fn($item) => [
                    'title' => $item->title,
                    'category' => $item->category?->name ?? 'بدون دسته',
                    'new' => $item->published_at->gte(now()->subDays(2)),
                ],
            );
        return view('welcome', [
            'portalDate' => [
                'weekday' => $today->copy()->locale('fa')->translatedFormat('l'),
                'persian' => $formatter->format($today) ?: '—',
                'gregorian' => $today->format('Y / F / j'),
            ],
            'latestNews' => $latestNews,
            'featuredNews' => $featuredNews,
            'headlines' => $latestNews->take(3),
            'slideDates' => $slideDates,
            'greetings' => $greetings,
            'news' => $news ?? []
        ]);
    }
}
