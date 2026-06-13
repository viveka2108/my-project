<?php

namespace App\Http\Controllers\Concerns;

use App\Support\ErpData;
use Illuminate\Support\Collection;

trait InteractsWithDestoneSession
{
    protected function destoneRows(string $sessionKey): Collection
    {
        ErpData::seedSessionData();

        return collect(session($sessionKey, []));
    }

    protected function destoneNextId(string $sessionKey): int
    {
        return (int) $this->destoneRows($sessionKey)->max('id') + 1;
    }

    protected function saveDestoneRows(string $sessionKey, Collection $rows): void
    {
        session([$sessionKey => $rows->values()->all()]);
    }

    protected function removeDestoneRow(string $sessionKey, int $id): void
    {
        $rows = $this->destoneRows($sessionKey)
            ->reject(fn ($row) => (int) ($row['id'] ?? 0) === $id);

        $this->saveDestoneRows($sessionKey, $rows);
    }
}
