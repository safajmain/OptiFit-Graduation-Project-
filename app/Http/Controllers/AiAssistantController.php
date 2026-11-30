<?php

namespace App\Http\Controllers;
 use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class AiAssistantController extends Controller
{
    public function chat(Request $request)
    {
        $user = $request->user();

        abort_unless((int) $user->role_id === 1, 403);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'gender' => 'required|in:male,female',
            'conversation_id' => 'nullable|uuid',
        ]);

        // Get user preferences from database
        $preferences = $user->preferences;

        // Determine assistant gender
        $gender = match (strtolower(trim($preferences?->gender ?? ''))) {
            'male', 'ذكر' => 'male',
            'female', 'أنثى', 'انثى' => 'female',
            default => $data['gender'],
        };

        // Prepare user profile
        $profile = array_filter([
            'height_cm' => $preferences?->height_cm !== null
                ? (float) $preferences->height_cm
                : null,

            'weight_kg' => $preferences?->weight_kg !== null
                ? (float) $preferences->weight_kg
                : null,

            'fitness_goal' => $preferences?->fitness_goal,

        ], fn ($value) => $value !== null && $value !== '');

        // Prepare AI request
        $payload = [
            'owner_id' => 'user-' . $user->id,
            'message' => $data['message'],
            'gender' => $gender,
            'conversation_id' => $data['conversation_id'] ?? null,
        ];

        if (!empty($profile)) {
            $payload['profile'] = $profile;
        }

        try {

            $response = Http::acceptJson()
                ->withHeaders([
                    'X-Internal-Token' => config('services.ai_assistant.token'),
                ])
                ->timeout((int) config('services.ai_assistant.timeout'))
                ->post(
                    rtrim(config('services.ai_assistant.url'), '/') . '/internal/chat',
                    $payload
                );

            if ($response->successful()) {
                return response()->json($response->json());
            }

            $status = $response->status();

            return response()->json([
                'message' => 'تعذر الحصول على رد من المساعد الذكي.',
            ], in_array($status, [422, 429, 503]) ? $status : 502);

        } catch (ConnectionException $e) {

            return response()->json([
                'message' => 'خدمة المساعد الذكي غير متاحة حالياً.',
            ], 503);
        }
    }

    public function smartPopup(Request $request)
{
    $user = $request->user();

    abort_unless((int) $user->role_id === 1, 403);

    $data = $request->validate([
        'page' => 'required|string|max:100',
        'event' => 'nullable|string|max:100',
        'gender' => 'required|in:male,female',
    ]);

    // Get user preferences from database
    $preferences = $user->preferences;

    // Determine assistant gender
    $gender = match (strtolower(trim($preferences?->gender ?? ''))) {
        'male', 'ذكر' => 'male',
        'female', 'أنثى', 'انثى' => 'female',
        default => 'male',
    };

    // Prepare real user context
    $context = array_filter([
        'height_cm' => $preferences?->height_cm !== null
            ? (float) $preferences->height_cm
            : null,

        'weight_kg' => $preferences?->weight_kg !== null
            ? (float) $preferences->weight_kg
            : null,

        'fitness_goal' => $preferences?->fitness_goal,

    ], fn ($value) => $value !== null && $value !== '');

    // Prepare Smart Popup request
    $payload = [
        'page' => $data['page'],
        'event' => $data['event'] ?? 'page_entered',
        'gender' => $gender,
        'context' => (object) $context,
    ];

    try {

        $response = Http::acceptJson()
            ->withHeaders([
                'X-Internal-Token' => config('services.ai_assistant.token'),
            ])
            ->timeout((int) config('services.ai_assistant.timeout'))
            ->post(
                rtrim(config('services.ai_assistant.url'), '/')
                    . '/internal/smart-popup',
                $payload
            );

        if ($response->successful()) {
            return response()->json($response->json());
        }

        $status = $response->status();

        return response()->json([
            'message' => 'تعذر الحصول على الرسالة الذكية.',
        ], in_array($status, [422, 429, 503]) ? $status : 502);

    } catch (ConnectionException $e) {

        return response()->json([
            'message' => 'خدمة المساعد الذكي غير متاحة حالياً.',
        ], 503);
    }
}
}