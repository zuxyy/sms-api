<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Project;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sms-gateway:project-create {name} {--description=} {--provider=fake}', function () {
    $provider = strtolower((string) $this->option('provider'));
    $allowed = ['fake', 'eskiz', 'playmobile'];

    if (!in_array($provider, $allowed, true)) {
        $this->error('Invalid provider. Allowed: '.implode(', ', $allowed));
        return 1;
    }

    $project = Project::query()->create([
        'name' => (string) $this->argument('name'),
        'description' => $this->option('description') ? (string) $this->option('description') : null,
        'provider' => $provider,
    ]);

    $this->info("Project ID: {$project->id}");
    $this->info("Provider: {$project->provider}");
    $this->info("API Key: {$project->api_key}");

    return 0;
})->purpose('Create an SMS Gateway project and output its API key');
