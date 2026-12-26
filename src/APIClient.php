<?php

namespace GarchiCMS;

use GarchiCMS\Exceptions\GarchiAPIException;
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

    /**
     * Like request(), but a refusal is thrown instead of returned.
     *
     * @param array<string, mixed> $options Guzzle options.
     * @return array<string, mixed>
     * @throws GarchiAPIException when the API refuses the request
     */
    public function requestOrFail(string $method, string $uri, array $options = []): array {
        $response = $this->request($method, $uri, $options);

        if (!is_array($response) || isset($response['error'])) {
            $response = is_array($response) ? $response : [];
            throw new GarchiAPIException('API Error: ' . ($response['message'] ?? $response['error'] ?? 'The response could not be read.'), $response['status'] ?? 0, $response);
        }

        return $response;
    }

    /**
     * Send a request about something in a space and return the response body.
     * Unlike request(), a refusal is thrown with its status and details.
     *
     * @param string $method GET or POST.
     * @param array<int, string|int> $path The parts of the address after /space.
     * @param array<string, mixed> $options Guzzle options.
     * @return array<string, mixed>
     * @throws GarchiAPIException when the API refuses the request
     * @throws \GuzzleHttp\Exception\GuzzleException when the API cannot be reached
     */
    public function send(string $method, array $path, array $options = []): array {
        $url = 'https://garchi.co.uk/api/v2/space/' . implode('/', array_map(fn($part) => rawurlencode((string) $part), $path));
        $response = $this->client->request($method, $url, ['http_errors' => false] + $options);
        $status = $response->getStatusCode();
        $body = json_decode((string) $response->getBody(), true);

        if ($status < 200 || $status >= 300 || !is_array($body)) {
            $body = is_array($body) ? $body : [];
            throw new GarchiAPIException($body['message'] ?? "The Garchi API answered with status {$status}.", $status, $body);
        }

        return $body;
    }

    /**
     * The parameters to send in a request, without those that are part of its address.
     *
     * @param array<string, mixed> $params
     * @return array{json: object}
     */
    public static function jsonWithout(array $params, string ...$names): array {
        return ['json' => (object) array_diff_key($params, array_flip($names))];
    }

    /**
     * @param array<string, mixed> $params
     * @return array{query: array<string, mixed>}
     */
    public static function queryWithout(array $params, string ...$names): array {
        return ['query' => array_diff_key($params, array_flip($names))];
    }
}
