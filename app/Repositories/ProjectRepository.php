<?php

namespace App\Repositories;

use App\Models\Project;

class ProjectRepository
{
    public function findByApiKey(string $apiKey): ?Project
    {
        return Project::query()->where('api_key', $apiKey)->first();
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function create(array $attributes): Project
    {
        return Project::query()->create($attributes);
    }
}

