<?php

namespace GarchiCMS;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\NetworkException;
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
        } catch (ConnectException $e) {
            throw $e;
        } catch (RequestException | NetworkException $e) {
            // Supports Guzzle 7 and 8. NetworkException exists only in Guzzle 8, where
            // only exceptions that carry a response have getResponse().
            $response = method_exists($e, 'getResponse') ? $e->getResponse() : null;

            // The API's own message (for example why changes could not be
            // published) and the HTTP status come with the error when there is a response.
            $body = $response ? json_decode((string) $response->getBody(), true) : null;

            return array_filter([
                'error' => $e->getMessage(),
                'status' => $response ? $response->getStatusCode() : null,
                'message' => is_array($body) ? ($body['message'] ?? null) : null,
            ], fn ($value) => $value !== null);
        }
    }
}
