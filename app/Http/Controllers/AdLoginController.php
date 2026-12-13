<?php

namespace App\Http\Controllers;

use App\Services\ActiveDirectory;
use App\Services\AdUserSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AdLoginController extends Controller
{
    public function show(): View
    {
        return view('auth.ad-login');
    }

    public function store(
        Request $request,
        ActiveDirectory $directory,
        AdUserSync $sync
    ): RedirectResponse {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:254'],
            'password' => ['required', 'string', 'max:1024'],
        ]);

        $key = 'ad-login:' . hash(
            'sha256',
            Str::lower(trim($data['username'])) . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'username' => "تلاش‌های ورود زیاد است؛ {$seconds} ثانیه صبر کنید.",
            ]);
        }

        RateLimiter::hit($key, 60);

        try {
            $profile = $directory->authenticate(
                $data['username'],
                $data['password']
            );

            $user = $sync->sync($profile);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'username' => 'ورود فعلاً ممکن نیست؛ با مدیر سامانه تماس بگیرید.',
            ]);
        }

        RateLimiter::clear($key);

        Auth::login($user);
        $request->session()->regenerate();

        // return redirect()->intended('/purchase-requests/create');
        $request->session()->forget('url.intended');

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
