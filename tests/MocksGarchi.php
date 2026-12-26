<?php

namespace GarchiCMS\Tests;

use GarchiCMS\GarchiCMS;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;

/**
 * An SDK whose responses are given by the test, and the requests it sent.
 */
trait MocksGarchi {
    /** @var array<int, array{request: \Psr\Http\Message\RequestInterface}> */
    private array $sent = [];

    private function garchi(Response ...$responses): GarchiCMS {
        $garchi = new GarchiCMS('test-key');
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->sent));

        // Every wrapper shares one API client: swap only its connection.
        $api = new \ReflectionProperty($garchi->headless, 'client');
        $api->setAccessible(true);
        $connection = new \ReflectionProperty($api->getValue($garchi->headless), 'client');
        $connection->setAccessible(true);
        $connection->setValue($api->getValue($garchi->headless), new Client([
            'handler' => $stack,
            'headers' => ['Content-Type' => 'application/json', 'Authorization' => 'Bearer test-key'],
        ]));

        return $garchi;
    }
}
