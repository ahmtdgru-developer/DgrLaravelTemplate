<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Application\Mail\Contracts\OutboundEmailLogRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\OutboundEmailLog;

final class EloquentOutboundEmailLogRepository implements OutboundEmailLogRepositoryInterface
{
    public function create(array $attributes): void
    {
        OutboundEmailLog::query()->create($attributes);
    }
}
