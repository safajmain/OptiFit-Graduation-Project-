<?php

namespace Tests\Feature;

use App\Services\GymRecommendationClient;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GymRecommendationClientTest extends TestCase
{
    public function test_recommendation_request_sends_the_internal_token_and_parses_results(): void
    {
        config([
            'services.gym_recommendation.url' => 'https://recommendation.example.test',
            'services.gym_recommendation.token' => 'test-token',
        ]);
        Http::fake([
            '*' => Http::response([
                'ranked_gyms' => [['id' => 17]],
                'recommendations' => [['id' => 17]],
            ]),
        ]);

        $response = app(GymRecommendationClient::class)->recommend(['activity' => 'Yoga'], []);

        $this->assertSame(17, $response['ranked_gyms'][0]['id']);
        Http::assertSent(fn (Request $request): bool =>
            $request->url() === 'https://recommendation.example.test/recommend'
            && $request->hasHeader('X-Internal-Token', 'test-token')
        );
    }

    public function test_recommendation_http_errors_are_raised_for_controller_handling(): void
    {
        config([
            'services.gym_recommendation.url' => 'https://recommendation.example.test',
            'services.gym_recommendation.token' => 'test-token',
        ]);
        Http::fake(['*' => Http::response(['error' => 'Unavailable.'], 503)]);

        $this->expectException(RequestException::class);

        app(GymRecommendationClient::class)->recommend([], []);
    }

    public function test_recommendation_timeout_defaults_to_ninety_seconds(): void
    {
        config(['services.gym_recommendation.timeout' => 10]);
        $timeout = null;
        Http::fake(function (Request $request, array $options) use (&$timeout) {
            $timeout = $options['timeout'];

            return Http::response([
                'ranked_gyms' => [],
                'recommendations' => [],
            ]);
        });

        app(GymRecommendationClient::class)->recommend([], []);

        $this->assertSame(90, $timeout);
    }
}
