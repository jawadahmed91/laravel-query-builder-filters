<?php

declare(strict_types=1);

namespace LaravelExamples\QueryBuilderFilters;

use Illuminate\Database\ConnectionInterface;

final class ProjectSearch
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function search(int $workspace, ?string $status = null): array
    {
        return $this->db->table('projects')->where('workspace_id', $workspace)
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->orderBy('id')->pluck('name')->all();
    }
}
