<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class GoogleMobileOAuthHandoff
{
    private const CODE_LIFETIME_SECONDS = 90;

    public function issue(User $user, string $state, string $codeChallenge): string
    {
        $code = bin2hex(random_bytes(32));

        Cache::put($this->codeKey($code), [
            'user_id' => $user->getKey(),
            'state' => $state,
            'code_challenge' => $codeChallenge,
        ], now()->addSeconds(self::CODE_LIFETIME_SECONDS));

        return $code;
    }

    public function redeem(string $code, string $state, string $verifier): ?User
    {
        if (!preg_match('/\A[a-f0-9]{64}\z/i', $code)
            || !preg_match('/\A[A-Za-z0-9_-]{43}\z/', $state)
            || !preg_match('/\A[A-Za-z0-9._~-]{43,128}\z/', $verifier)) {
            return null;
        }

        $codeHash = hash('sha256', $code);
        $lock = Cache::lock("google-mobile-oauth:lock:{$codeHash}", 10);

        if (!$lock->get()) {
            return null;
        }

        try {
            $handoff = Cache::get($this->codeKey($code));

            if (!is_array($handoff)
                || !hash_equals((string) ($handoff['state'] ?? ''), $state)
                || !hash_equals((string) ($handoff['code_challenge'] ?? ''), self::challengeFor($verifier))) {
                return null;
            }

            $user = User::find($handoff['user_id'] ?? null);

            if (!$user) {
                return null;
            }

            Cache::forget($this->codeKey($code));

            return $user;
        } finally {
            $lock->release();
        }
    }

    public static function challengeFor(string $verifier): string
    {
        return rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
    }

    private function codeKey(string $code): string
    {
        return 'google-mobile-oauth:code:'.hash('sha256', $code);
    }
}
