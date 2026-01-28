<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

class CorrelationIdProcessor implements ProcessorInterface
{
    public function __invoke(LogRecord $record): LogRecord
    {
        $correlationId = request()->header('X-Correlation-ID');

        if ($correlationId) {
            $record->extra['correlation_id'] = $correlationId;
        }

        return $record;
    }
}
