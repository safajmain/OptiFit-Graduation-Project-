<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class GymRecommendationClient
{
    /**
     * @throws RequestException
     */
    public function recommend(array $user, array $gyms): array
    {
        $baseUrl = rtrim(
            (string) config('services.gym_recommendation.url'),
            '/'
        );

        $response = Http::acceptJson()
            ->timeout((int) config('services.gym_recommendation.timeout', 10))
            ->post($baseUrl . '/recommend', [
                'user' => $user,
                'gyms' => $gyms,
            ])
            ->throw()
            ->json();

        if (
            !is_array($response)
            || !isset($response['ranked_gyms'])
            || !is_array($response['ranked_gyms'])
            || !isset($response['recommendations'])
            || !is_array($response['recommendations'])
        ) {
            throw new UnexpectedValueException(
                'Gym recommendation API returned an invalid response.'
            );
        }

        return $response;
    }
}
