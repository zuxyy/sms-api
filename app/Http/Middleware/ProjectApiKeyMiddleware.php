<?php

namespace App\Http\Middleware;

use App\Repositories\ProjectRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProjectApiKeyMiddleware
{
    public function __construct(private readonly ProjectRepository $projects)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->input('api_key')
            ?? $request->query('api_key')
            ?? $request->header('X-API-KEY');

        if (!is_string($apiKey) || $apiKey === '') {
            return response()->json([
                'message' => 'API key is required.',
            ], 401);
        }

        $project = $this->projects->findByApiKey($apiKey);

        if (!$project) {
            return response()->json([
                'message' => 'Invalid API key.',
            ], 401);
        }

        $request->attributes->set('project', $project);

        return $next($request);
    }
}
