<?php

namespace App\Repositories;

use App\Enums\SmsStatus;
use App\Models\Project;
use App\Models\SmsMessage;
use Illuminate\Database\Eloquent\Builder;

class SmsMessageRepository
{
    public function createPending(Project $project, string $phone, string $message): SmsMessage
    {
        return SmsMessage::query()->create([
            'project_id' => $project->id,
            'phone' => $phone,
            'message' => $message,
            'status' => SmsStatus::Pending,
            'provider' => $project->provider,
        ]);
    }

    /**
     * @return Builder<SmsMessage>
     */
    public function historyQuery(Project $project): Builder
    {
        return SmsMessage::query()
            ->where('project_id', $project->id)
            ->orderByDesc('id');
    }
}

