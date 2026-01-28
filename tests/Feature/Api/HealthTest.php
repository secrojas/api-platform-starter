<?php

declare(strict_types=1);

describe('Health Check API', function () {
    it('returns healthy status', function () {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'status',
                    'timestamp',
                    'services' => [
                        'database',
                        'cache',
                    ],
                    'version',
                    'environment',
                ],
                'meta' => [
                    'correlation_id',
                    'timestamp',
                ],
            ])
            ->assertJsonPath('data.status', 'healthy');
    });

    it('includes correlation id in response', function () {
        $correlationId = 'test-correlation-id-123';

        $response = $this->getJson('/api/v1/health', [
            'X-Correlation-ID' => $correlationId,
        ]);

        $response->assertStatus(200)
            ->assertHeader('X-Correlation-ID', $correlationId)
            ->assertJsonPath('meta.correlation_id', $correlationId);
    });

    it('generates correlation id when not provided', function () {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200);
        expect($response->headers->get('X-Correlation-ID'))->not->toBeEmpty();
    });
});
