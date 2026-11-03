<?php

namespace GarchiCMS;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class APIClient {
    protected $client;

    public function __construct($apiKey, $headers = []) {
        $this->client = new Client([
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $apiKey,
                ...$headers
            ]
        ]);
    }

    public function request($method, $uri, $options = []) {
        try {
            $url = "https://garchi.co.uk/api/v2" . $uri;
            $response = $this->client->request($method, $url, $options);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            // The API's own message (for example why changes could not be
            // published) and the HTTP status come with the error when there is a response.
            $body = $e->hasResponse() ? json_decode((string) $e->getResponse()->getBody(), true) : null;

            return array_filter([
                'error' => $e->getMessage(),
                'status' => $e->hasResponse() ? $e->getResponse()->getStatusCode() : null,
                'message' => is_array($body) ? ($body['message'] ?? null) : null,
            ], fn ($value) => $value !== null);
        }
    }
}
