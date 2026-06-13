<?php

namespace App\Http\Controllers\Concerns;

use App\Support\ErpData;
use Illuminate\Support\Collection;

trait InteractsWithKilnSession
{
    protected function kilnRows(string $sessionKey): Collection
    {
        ErpData::seedSessionData();

        return collect(session($sessionKey, []));
    }

    protected function kilnNextId(string $sessionKey): int
    {
        return (int) $this->kilnRows($sessionKey)->max('id') + 1;
    }

    protected function saveKilnRows(string $sessionKey, Collection $rows): void
    {
        session([$sessionKey => $rows->values()->all()]);
    }

    protected function removeKilnRow(string $sessionKey, int $id): void
    {
        $rows = $this->kilnRows($sessionKey)
            ->reject(fn ($row) => (int) ($row['id'] ?? 0) === $id);

        $this->saveKilnRows($sessionKey, $rows);
    }
}
