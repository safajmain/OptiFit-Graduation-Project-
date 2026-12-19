<?php

namespace Tests\Feature;

use App\Services\CloudinaryStatusClient;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Mockery;
use Psr\Http\Client\ClientInterface;
use Tests\TestCase;

class CloudinaryStatusClientTest extends TestCase
{
    public function test_it_captures_the_http_status_from_the_psr_client(): void
    {
        $request = new Request('POST', 'https://api.cloudinary.com/upload');
        $response = new Response(401);
        $client = Mockery::mock(ClientInterface::class);
        $client->shouldReceive('sendRequest')
            ->once()
            ->with($request)
            ->andReturn($response);
        $statusClient = new CloudinaryStatusClient($client);

        $this->assertSame($response, $statusClient->sendRequest($request));
        $this->assertSame(401, $statusClient->lastStatus);
    }
}
