<?php

namespace App\Services;

use GuzzleHttp\Client;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class CloudinaryStatusClient implements ClientInterface
{
    private ClientInterface $client;

    public ?int $lastStatus = null;

    public function __construct(?ClientInterface $client = null)
    {
        $this->client = $client ?? new Client(['verify' => true]);
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $response = $this->client->sendRequest($request);
        $this->lastStatus = $response->getStatusCode();

        return $response;
    }
}
