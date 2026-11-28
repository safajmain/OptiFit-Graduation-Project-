<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Facility;
use App\Models\Gym;
use App\Services\GymRecommendationClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GymDirectoryController extends Controller
{


    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:100'],
            'activity' => ['nullable', 'integer', 'exists:activities,activity_id'],
            'facility' => ['nullable', 'integer', 'exists:facilities,facility_id'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', Rule::in(['newest', 'name', 'rating', 'price'])],
        ]);

        $query = $this->approvedQuery();

        $query->when(
            $filters['q'] ?? null,
            function (Builder $builder, string $term): void {
                $builder->where(function (Builder $search) use ($term): void {
                    $search->where('gym_name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhere('city', 'like', "%{$term}%")
                        ->orWhere('area', 'like', "%{$term}%");
                });
            }
        )->when(
            $filters['city'] ?? null,
            function (Builder $builder, string $city): void {
                $builder->where(function (Builder $location) use ($city): void {
                    $location->where('city', 'like', "%{$city}%")
                        ->orWhere('area', 'like', "%{$city}%");
                });
            }
        )->when(
            $filters['activity'] ?? null,
            fn(Builder $builder, int $id) =>
            $builder->whereHas(
                'activities',
                fn(Builder $relation) =>
                $relation->where('activities.activity_id', $id)
            )
        )->when(
            $filters['facility'] ?? null,
            fn(Builder $builder, int $id) =>
            $builder->whereHas(
                'facilities',
                fn(Builder $relation) =>
                $relation->where('facilities.facility_id', $id)
            )
        )->when(
            $filters['max_price'] ?? null,
            fn(Builder $builder, $price) =>
            $builder->whereHas(
                'memberships',
                fn(Builder $relation) =>
                $relation->where('price_jod', '<=', $price)
            )
        );

        match ($filters['sort'] ?? 'newest') {
            'name' => $query->orderBy('gym_name'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            'price' => $query->orderBy('memberships_min_price_jod'),
            default => $query->latest('gym_id'),
        };

        $gyms = $query->paginate(12)->withQueryString();

        $activities = Activity::query()
            ->orderBy('activity_name')
            ->get();

        $facilities = Facility::query()
            ->orderBy('facility_name')
            ->get();

        $favoriteIds = $request->user()
            ->favoriteGyms()
            ->pluck('gyms.gym_id')
            ->map(fn($id) => (int) $id);

        $mapGyms = $this->approvedQuery()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [-90, 90])
            ->whereBetween('longitude', [-180, 180])
            ->get()
            ->map(fn(Gym $gym): array => [
                'id' => (int) $gym->gym_id,
                'name' => $gym->gym_name,
                'lat' => (float) $gym->latitude,
                'lng' => (float) $gym->longitude,
                'url' => route('gyms.show', $gym),
                'city' => $gym->city,
                'area' => $gym->area,
                'price' => $gym->memberships_min_price_jod,
            ])
            ->values();

        return view('optifit.user.gyms.index', compact(
            'gyms',
            'activities',
            'facilities',
            'filters',
            'favoriteIds',
            'mapGyms'
        ));
    }



    public function show(Request $request, Gym $gym): View
    {
        $this->authorize('view', $gym);

        $gym->load([
            'owner',
            'activities',
            'facilities',
            'memberships',
            'workingHours',
            'images',
            'reviews.user',
        ])->loadCount('favoritedByUsers')
            ->loadAvg('reviews', 'rating');

        $isFavorite = $request->user()
            ->favoriteGyms()
            ->where('gyms.gym_id', $gym->gym_id)
            ->exists();

        $myReview = $gym->reviews()
            ->where('user_id', $request->user()->id)
            ->first();

        return view('optifit.user.gyms.show', compact(
            'gym',
            'isFavorite',
            'myReview'
        ));
    }

    public function compare(Request $request): View
    {
        $data = $request->validate([
            'gyms' => ['nullable', 'array', 'max:3'],
            'gyms.*' => [
                'integer',
                'distinct',
                'exists:gyms,gym_id',
            ],
        ]);

        $ids = collect($data['gyms'] ?? [])
            ->map(fn($id) => (int) $id)
            ->all();

        $gyms = $ids
            ? $this->approvedQuery()
            ->whereIn('gym_id', $ids)
            ->get()
            ->sortBy(
                fn(Gym $gym) =>
                array_search((int) $gym->gym_id, $ids, true)
            )
            ->values()
            : collect();

        $availableGyms = Gym::query()
            ->where('verification_status', 'approved')
            ->orderBy('gym_name')
            ->get(['gym_id', 'gym_name']);

        return view('optifit.user.gyms.compare', compact(
            'gyms',
            'availableGyms',
            'ids'
        ));
    }

    public function map(): View
    {
        $gyms = $this->approvedQuery()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [-90, 90])
            ->whereBetween('longitude', [-180, 180])
            ->get();

        $mapGyms = $gyms->map(
            fn(Gym $gym): array => [
                'id' => (int) $gym->gym_id,
                'name' => $gym->gym_name,
                'lat' => (float) $gym->latitude,
                'lng' => (float) $gym->longitude,
                'url' => route('gyms.show', $gym),
                'city' => $gym->city,
                'area' => $gym->area,
            ]
        )->values();

        return view('optifit.user.gyms.map', compact(
            'gyms',
            'mapGyms'
        ));
    }

    public function assistant(
        Request $request,
        GymRecommendationClient $recommendationClient
    ): View
    {
        $coordinates = $request->validate([
            'lat' => ['required_with:lng', 'numeric', 'between:-90,90'],
            'lng' => ['required_with:lat', 'numeric', 'between:-180,180'],
        ]);

        $hasSelectedLocation = isset($coordinates['lat'], $coordinates['lng']);
        $selectedLat = $hasSelectedLocation ? (float) $coordinates['lat'] : null;
        $selectedLng = $hasSelectedLocation ? (float) $coordinates['lng'] : null;
        $radiusKm = 5;

        $user = $request->user();
        $preference = $user->preferences()->first();
        $activityNames = $user->preferredActivities()
            ->pluck('activity_name')
            ->values();
        $facilityNames = $user->preferredFacilities()
            ->pluck('facility_name')
            ->values();
        $availableTimes = $user->availableTimes()
            ->get()
            ->mapWithKeys(fn($time): array => [
                mb_strtolower($time->day_of_week) => [
                    'start' => substr((string) $time->start_time, 0, 5),
                    'end' => substr((string) $time->end_time, 0, 5),
                ],
            ]);
        $preferredLocation = trim((string) $preference?->location);
        $budget = $preference?->max_budget !== null
            ? (float) $preference->max_budget
            : null;

        $hasPreferences = $activityNames->isNotEmpty()
            || $facilityNames->isNotEmpty()
            || $budget !== null
            || $preferredLocation !== ''
            || $availableTimes->isNotEmpty()
            || $hasSelectedLocation;

        $recommendations = collect();
        $comparisonGyms = collect();

        if ($hasPreferences) {
            $gyms = $this->approvedQuery()->get();
            $recommendationUser = [
                'preferred_activities' => $activityNames->all(),
                'preferred_facilities' => $facilityNames->all(),
                'preferred_location' => $preferredLocation ?: null,
                'max_budget_jod' => $budget,
'required_facilities' => [],
               'location' => $hasSelectedLocation
                    ? [
                        'latitude' => $selectedLat,
                        'longitude' => $selectedLng,
                    ]
                    : [],
                'max_distance_km' => $hasSelectedLocation
                    ? $radiusKm
                    : null,
                'require_max_distance' => $hasSelectedLocation,
                'available_times' => $availableTimes->all(),
            ];

            $recommendationGyms = $gyms
                ->map(fn(Gym $gym): array => [
                    'id' => (int) $gym->gym_id,
                    'name' => $gym->gym_name,
                    'city' => $gym->city,
                    'area' => $gym->area,
                    'address' => $gym->address,
                    'activities' => $gym->activities
                        ->pluck('activity_name')
                        ->values()
                        ->all(),
                    'facilities' => $gym->facilities
                        ->pluck('facility_name')
                        ->values()
                        ->all(),
                    'latitude' => $gym->latitude !== null
                        ? (float) $gym->latitude
                        : null,
                    'longitude' => $gym->longitude !== null
                        ? (float) $gym->longitude
                        : null,
                    'minimum_price_jod' => $gym->memberships_min_price_jod !== null
                        ? (float) $gym->memberships_min_price_jod
                        : null,
                    'opening_hours' => $gym->workingHours
                        ->mapWithKeys(fn($hours): array => [
                            mb_strtolower($hours->day_of_week) => [
                                'open' => substr((string) $hours->open_time, 0, 5),
                                'close' => substr((string) $hours->close_time, 0, 5),
                            ],
                        ])
                        ->all(),
                ])
                ->values()
                ->all();

            try {
                $response = $recommendationClient->recommend(
                    $recommendationUser,
                    $recommendationGyms
                );
            } catch (ConnectionException | RequestException $exception) {
                report($exception);
                abort(
                    503,
                    'خدمة التوصية غير متاحة. شغّل خدمة gym-recommendation ثم حاول مرة أخرى.'
                );
            }

            $rankedIds = collect($response['ranked_gyms'])
                ->mapWithKeys(fn(array $result, int $rank): array => [
                    (int) $result['id'] => [
                        'rank' => $rank,
                        'result' => $result,
                    ],
                ]);

            $comparisonGyms = $gyms
                ->filter(fn(Gym $gym): bool => $rankedIds->has((int) $gym->gym_id))
                ->sortBy(fn(Gym $gym): int => $rankedIds->get((int) $gym->gym_id)['rank'])
                ->values();

            foreach ($comparisonGyms as $gym) {
                $result = $rankedIds->get((int) $gym->gym_id)['result'];
                $gym->setAttribute('match_score', $result['final_score']);
                $gym->setAttribute('match_coverage', $result['coverage']);
                $gym->setAttribute('match_reasons', $result['reasons']);
                $gym->setAttribute('match_status', $result['status']);
            }

            $recommendations = $comparisonGyms
                ->filter(fn(Gym $gym): bool => $gym->match_status === 'eligible')
                ->values();
        }

        return view('optifit.user.gyms.assistant', compact(
            'recommendations',
            'comparisonGyms',
            'preference',
            'activityNames',
            'facilityNames',
            'hasPreferences',
            'hasSelectedLocation',
            'selectedLat',
            'selectedLng',
            'radiusKm'
        ));
    }

    private function approvedQuery(): Builder
    {
        return Gym::query()
            ->where('verification_status', 'approved')
            ->with([
                'owner',
                'activities',
                'facilities',
                'memberships',
                'workingHours',
                'images',
            ])
            ->withCount([
                'reviews',
                'favoritedByUsers',
            ])
            ->withAvg('reviews', 'rating')
            ->withMin('memberships', 'price_jod');
    }
}
