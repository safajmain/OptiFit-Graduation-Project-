<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\GoogleMobileOAuthHandoff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        $url = Socialite::driver('google')->redirect()->getTargetUrl();

        $url .= '&prompt=select_account';

        return redirect()->away($url);
    }

    public function callback(Request $request, GoogleMobileOAuthHandoff $handoff)
    {
        $mobileFlow = $request->session()->get('google_mobile_oauth');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            if (is_array($mobileFlow)) {
                $request->session()->forget('google_mobile_oauth');

                return $this->mobileFailure((string) ($mobileFlow['state'] ?? ''), 'oauth_expired');
            }

            return redirect()->route('login')->withErrors([
                'email' => 'تعذر إكمال تسجيل الدخول عبر Google. حاول مجددًا.',
            ]);
        }

        if (
            empty($googleUser->getEmail()) ||
            !($googleUser->user['verified_email'] ?? false)
        ) {
            if (is_array($mobileFlow)) {
                $request->session()->forget('google_mobile_oauth');

                return $this->mobileFailure((string) ($mobileFlow['state'] ?? ''), 'google_account_invalid');
            }

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Google account must have a verified email address.',
                ]);
        }
        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            if (is_array($mobileFlow)) {
                $request->session()->forget('google_mobile_oauth');
                $code = $handoff->issue(
                    $user,
                    (string) $mobileFlow['state'],
                    (string) $mobileFlow['code_challenge']
                );

                return $this->mobileSuccess($code, (string) $mobileFlow['state']);
            }

            Auth::login($user);

            return redirect()->route('dashboard');
        }

        $existingUser = User::where('email', $googleUser->getEmail())->first();

        if ($existingUser) {
            if (is_array($mobileFlow)) {
                $request->session()->forget('google_mobile_oauth');

                return $this->mobileFailure((string) ($mobileFlow['state'] ?? ''), 'account_exists');
            }

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'This email already has an account. Please log in with your existing method first.',
                ]);
        }
        $user = User::create([
            'name' => $googleUser->getName() ?? 'Google User',
            'email' => $googleUser->getEmail(),
            'password' => Hash::make(Str::random(40)),
            'google_id' => $googleUser->getId(),
        ]);

        $user->email_verified_at = now();
        $user->role_id = 1;
        $user->save();

        if (is_array($mobileFlow)) {
            $request->session()->forget('google_mobile_oauth');
            $code = $handoff->issue(
                $user,
                (string) $mobileFlow['state'],
                (string) $mobileFlow['code_challenge']
            );

            return $this->mobileSuccess($code, (string) $mobileFlow['state']);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function redirectMobile(Request $request, GoogleMobileOAuthHandoff $handoff)
    {
        $data = $request->validate([
            'state' => ['required', 'string', 'regex:/\A[A-Za-z0-9_-]{43}\z/'],
            'code_challenge' => ['required', 'string', 'regex:/\A[A-Za-z0-9_-]{43}\z/'],
        ]);

        if ($user = $request->user()) {
            $code = $handoff->issue($user, $data['state'], $data['code_challenge']);

            return $this->mobileSuccess($code, $data['state']);
        }

        $request->session()->put('google_mobile_oauth', [
            'state' => $data['state'],
            'code_challenge' => $data['code_challenge'],
        ]);

        $url = Socialite::driver('google')->redirect()->getTargetUrl();

        return redirect()->away($url.'&prompt=select_account');
    }

    public function redeemMobile(Request $request, GoogleMobileOAuthHandoff $handoff)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'regex:/\A[a-f0-9]{64}\z/i'],
            'state' => ['required', 'string', 'regex:/\A[A-Za-z0-9_-]{43}\z/'],
            'code_verifier' => ['required', 'string', 'regex:/\A[A-Za-z0-9._~-]{43,128}\z/'],
        ]);

        $user = $handoff->redeem($data['code'], $data['state'], $data['code_verifier']);

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'انتهت جلسة تسجيل الدخول عبر Google. حاول مجددًا.',
            ]);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function mobileSuccess(string $code, string $state)
    {
        return redirect()->away('optifit://oauth/callback?'.http_build_query([
            'code' => $code,
            'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986));
    }

    private function mobileFailure(string $state, string $error)
    {
        return redirect()->away('optifit://oauth/callback?'.http_build_query([
            'error' => $error,
            'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986));
    }
}
