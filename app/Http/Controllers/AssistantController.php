<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Client\ConnectionException;

class AssistantController extends Controller
{
    /**
     * Get the current user's trusted fitness profile.
     */

private function getUserProfile($user): ?array
{
    $preference = $user->preferences()->first();

    if (!$preference) {
        return null;
    }

    $profile = [];

    $height = (float) $preference->height_cm;
    $weight = (float) $preference->weight_kg;

    // FastAPI accepts height from 80 to 250 cm.
    if ($height >= 80 && $height <= 250) {
        $profile['height_cm'] = $height;
    }

    // FastAPI accepts weight from 20 to 350 kg.
    if ($weight >= 20 && $weight <= 350) {
        $profile['weight_kg'] = $weight;
    }

    $goal = $preference->fitness_goal;

    if (is_string($goal) && $goal !== '' && strlen($goal) <= 80) {
        $profile['fitness_goal'] = $goal;
    }

    return empty($profile) ? null : $profile;
}


    /**
     * Resolve the persona from the authenticated user's database.
     */
    private function getUserGender($user): string
    {
        $gender = $user->preferences()->value('gender');

        return in_array($gender, ['male', 'female'], true)
            ? $gender
            : 'male';
    }

    /**
     * Get FastAPI configuration.
     */
    private function getAssistantConfig(): array
    {
        $url = rtrim(
            (string) config('services.shaker_nada.url'),
            '/'
        );

        $token = config('services.shaker_nada.internal_token');

        if (
            empty($url) ||
            empty($token) ||
            strlen($token) < 32
        ) {
            abort(503, 'Assistant service is not configured.');
        }

        return [
            'url' => $url,
            'token' => $token,
            'timeout' => (int) config(
                'services.shaker_nada.timeout',
                30
            ),
        ];
    }

    /**
     * Forward a request securely to FastAPI.
     */
    private function forwardToAssistant(
        string $endpoint,
        array $payload
    ) {
        $config = $this->getAssistantConfig();

        return Http::acceptJson()
            ->asJson()
            ->withHeaders([
                'X-Internal-Token' => $config['token'],
            ])
            ->timeout($config['timeout'])
            ->post(
                $config['url'] . $endpoint,
                $payload
            );
    }

    /**
     * Convert upstream errors into safe browser responses.
     */
    private function upstreamError(
        int $status
    ): JsonResponse {
        $messages = [
            404 => 'المحادثة غير موجودة أو غير متاحة.',
            409 => 'لا يمكن تغيير الشخصية داخل المحادثة الحالية.',
            422 => 'البيانات المرسلة غير صحيحة.',
            429 => 'وصلنا إلى حد الطلبات. حاول لاحقاً.',
            502 => 'حدث خطأ أثناء توليد رد المساعد.',
            503 => 'خدمة المساعد غير متاحة حالياً.',
        ];

        // Internal authentication errors must not be exposed.
        if ($status === 401) {
            $status = 503;
        }

        if (!isset($messages[$status])) {
            $status = 502;
        }

        return response()->json([
            'message' => $messages[$status],
        ], $status);
    }

    /**
     * POST /api/chat
     */
    public function chat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => [
                'required',
                'string',
                'max:2000',
            ],

            'conversation_id' => [
                'nullable',
                'string',
                'max:128',
            ],
        ]);

        $message = trim($data['message']);

        if ($message === '') {
            return response()->json([
                'message' => 'الرجاء كتابة رسالة أولاً.',
            ], 422);
        }

        $user = $request->user();

        $payload = [
            // Never accept owner_id from the browser.
            'owner_id' => (string) $user->id,

            'message' => $message,

            // Persona comes from the authenticated user's profile.
            'gender' => $this->getUserGender($user),

            'conversation_id' => $data['conversation_id'] ?? null,

            // Profile comes from the database, not JavaScript.
            'profile' => $this->getUserProfile($user),
        ];

     
try {
    $response = $this->forwardToAssistant(
        '/internal/chat',
        $payload
    );

    if (!$response->successful()) {
\Illuminate\Support\Facades\Log::error('SHAKER API ERROR', [
            'body' => $response->body(),
        ]);

        return response()->json([
            'message' => 'فشل اتصال المساعد.',
            'ai_status' => $response->status(),
            'ai_error' => $response->json() ?? $response->body(),
        ], 502);
    }

    $result = $response->json();

    if (
        !is_array($result) ||
        empty($result['reply']) ||
        empty($result['conversation_id'])
    ) {
        return response()->json([
            'message' => 'استجابة غير صحيحة من خدمة المساعد.',
        ], 502);
    }

    return response()->json([
        'reply' => $result['reply'],
        'conversation_id' => $result['conversation_id'],
    ]);

} catch (ConnectionException $exception) {
    report($exception);

    return response()->json([
        'message' => 'تعذر الاتصال بخدمة المساعد.',
    ], 503);
}

    }

    /**
     * POST /api/smart-popup
     */
    public function smartPopup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'page' => [
                'required',
                'string',
                'max:60',
                'regex:/^[a-z][a-z0-9-]*$/',
            ],

            'event' => [
                'required',
                'string',
                'max:64',
                'regex:/^[a-z][a-z0-9_]*$/',
            ],

            'context' => [
                'nullable',
                'array',
            ],
        ]);

        $context = $data['context'] ?? [];

        // Validate only the context fields supported by FastAPI.
        $validatedContext = Validator::make(
            $context,
            [
                'age' => 'sometimes|integer|min:13|max:120',

                'height_cm' => 'sometimes|numeric|between:80,250',

                'weight_kg' => 'sometimes|numeric|between:20,350',

                'fitness_goal' => 'sometimes|string|max:80',

                'activity_level' => 'sometimes|in:beginner,intermediate,advanced',

                'gym_name' => 'sometimes|string|max:120',

                'activities' => 'sometimes|array|max:15',

                'activities.*' => 'required|string|max:80',

                'facilities' => 'sometimes|array|max:15',

                'facilities.*' => 'required|string|max:80',

                'distance_km' => 'sometimes|numeric|between:0,500',

                'opening_hours' => 'sometimes|string|max:250',
            ]
        )->validate();

        // Profile fields must always come from Laravel's database.
        $user = $request->user();

        $trustedProfile = $this->getUserProfile($user) ?? [];

        $safeContext = array_merge(
            array_diff_key(
                $validatedContext,
                array_flip([
                    'age',
                    'height_cm',
                    'weight_kg',
                    'fitness_goal',
                    'activity_level',
                ])
            ),
            $trustedProfile
        );

        $payload = [
            'page' => $data['page'],
            'event' => $data['event'],

            // Never trust browser-supplied gender.
            'gender' => $this->getUserGender($user),

            'context' => $safeContext,
        ];

        try {
            $response = $this->forwardToAssistant(
                '/internal/smart-popup',
                $payload
            );

            if (!$response->successful()) {
                return $this->upstreamError(
                    $response->status()
                );
            }

            $result = $response->json();

            if (
                !is_array($result) ||
                empty($result['message'])
            ) {
                return response()->json([
                    'message' => 'استجابة غير صحيحة من خدمة المساعد.',
                ], 502);
            }

            return response()->json([
                'message' => $result['message'],
                'robot_state' => $result['robot_state'] ?? 'idle',
                'display_seconds' => $result['display_seconds'] ?? 5,
            ]);

        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'تعذر الاتصال بخدمة المساعد.',
            ], 503);
        }
    }
}
