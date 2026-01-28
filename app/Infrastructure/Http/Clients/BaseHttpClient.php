<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Clients;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Log;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

abstract class BaseHttpClient
{
    protected Client $client;

    protected int $timeout = 30;

    protected int $retries = 3;

    protected array $retryDelays = [1000, 2000, 4000];

    public function __construct(
        protected string $baseUrl,
        protected array $defaultHeaders = [],
    ) {
        $this->client = $this->createClient();
    }

    protected function createClient(): Client
    {
        $stack = HandlerStack::create();

        $stack->push(Middleware::retry(
            $this->retryDecider(),
            $this->retryDelay()
        ));

        $stack->push($this->logMiddleware());

        return new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => $this->timeout,
            'headers' => array_merge([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ], $this->defaultHeaders),
            'handler' => $stack,
        ]);
    }

    protected function retryDecider(): callable
    {
        return function (
            int $retries,
            RequestInterface $request,
            ?ResponseInterface $response = null,
            ?\Exception $exception = null
        ): bool {
            if ($retries >= $this->retries) {
                return false;
            }

            if ($exception instanceof GuzzleException) {
                return true;
            }

            if ($response && $response->getStatusCode() >= 500) {
                return true;
            }

            return false;
        };
    }

    protected function retryDelay(): callable
    {
        return function (int $retries): int {
            return $this->retryDelays[$retries] ?? 4000;
        };
    }

    protected function logMiddleware(): callable
    {
        return Middleware::tap(
            function (RequestInterface $request, array $options) {
                $correlationId = $options['headers']['X-Correlation-ID'] ?? null;

                Log::channel('api')->info('HTTP Request', [
                    'method' => $request->getMethod(),
                    'uri' => (string) $request->getUri(),
                    'correlation_id' => $correlationId,
                ]);
            },
            function (RequestInterface $request, array $options, ResponseInterface $response) {
                $correlationId = $options['headers']['X-Correlation-ID'] ?? null;

                Log::channel('api')->info('HTTP Response', [
                    'method' => $request->getMethod(),
                    'uri' => (string) $request->getUri(),
                    'status' => $response->getStatusCode(),
                    'correlation_id' => $correlationId,
                ]);
            }
        );
    }

    protected function get(string $uri, array $options = []): array
    {
        $response = $this->client->get($uri, $this->withCorrelationId($options));

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function post(string $uri, array $data = [], array $options = []): array
    {
        $options['json'] = $data;
        $response = $this->client->post($uri, $this->withCorrelationId($options));

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function put(string $uri, array $data = [], array $options = []): array
    {
        $options['json'] = $data;
        $response = $this->client->put($uri, $this->withCorrelationId($options));

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function delete(string $uri, array $options = []): array
    {
        $response = $this->client->delete($uri, $this->withCorrelationId($options));

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function withCorrelationId(array $options): array
    {
        $correlationId = request()->header('X-Correlation-ID');

        if ($correlationId) {
            $options['headers']['X-Correlation-ID'] = $correlationId;
        }

        return $options;
    }
}
