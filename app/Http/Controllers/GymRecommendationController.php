<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use App\Services\GymImageStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GymRecommendationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load([
            'preferences',
            'preferredActivities',
            'preferredFacilities',
            'availableTimes',
        ]);

        $gyms = Gym::with([
            'activities',
            'facilities',
            'workingHours',
            'images',
        ])->get();

        $availableTimes = $user->availableTimes
            ->mapWithKeys(function ($time) {
                $days = [
                    'السبت' => 'saturday',
                    'الأحد' => 'sunday',
                    'الاحد' => 'sunday',
                    'الإثنين' => 'monday',
                    'الاثنين' => 'monday',
                    'الثلاثاء' => 'tuesday',
                    'الأربعاء' => 'wednesday',
                    'الاربعاء' => 'wednesday',
                    'الخميس' => 'thursday',
                    'الجمعة' => 'friday',
                ];

                $day = trim($time->day_of_week);
                $day = $days[$day] ?? strtolower($day);
                return [
                    $day => [
                        'start' => substr($time->start_time, 0, 5),
                        'end' => substr($time->end_time, 0, 5),
                    ],
                ];
            })->all();

        $payload = [
            'user' => [
                'user_id' => $user->id,
                'preferred_activities' => $user->preferredActivities
                    ->pluck('activity_name')->all(),
                'preferred_facilities' => $user->preferredFacilities
                    ->pluck('facility_name')->all(),
                'available_times' => $availableTimes,
            ],
            'gyms' => $gyms->map(function ($gym) {
                return [
                    'id' => $gym->gym_id,
                    'name' => $gym->gym_name,
                    'activities' => $gym->activities
                        ->pluck('activity_name')->all(),
                    'facilities' => $gym->facilities
                        ->pluck('facility_name')->all(),
                    'latitude' => $gym->latitude !== null
                        ? (float) $gym->latitude : null,
                    'longitude' => $gym->longitude !== null
                        ? (float) $gym->longitude : null,
                    'opening_hours' => $gym->workingHours
                        ->mapWithKeys(function ($hour) {
                            return [
                                strtolower(trim($hour->day_of_week)) => [
                                    'open' => substr($hour->open_time, 0, 5),
                                    'close' => substr($hour->close_time, 0, 5),
                                ],
                            ];
                        })->all(),
                ];
            })->all(),
        ];

        try {
            $recommendationUrl = rtrim(
                (string) config('services.gym_recommendation.url'),
                '/'
            ) . '/recommend';

            $response = Http::timeout(15)->post(
                $recommendationUrl,
                $payload
            );

            if (! $response->successful()) {
                return response()->json([
                    'message' => 'Recommendation API returned an error.',
                    'details' => $response->json(),
                ], 502);
            }

            $recommendations = collect($response->json('recommendations') ?? [])
                ->map(function ($recommendation) use ($gyms): array {
                    $gym = $gyms->firstWhere('gym_id', (int) ($recommendation['id'] ?? 0));
                    $recommendation['image_url'] = $gym?->primaryImageUrl()
                        ?? app(GymImageStorage::class)->fallbackUrl();

                    return $recommendation;
                })
                ->all();

            return view('optifit.user.recommendations', compact('recommendations'));
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Recommendation service is unavailable.',
            ], 503);
        }
    }
}
