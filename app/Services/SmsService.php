<?php

namespace App\Services;

use App\Jobs\SendSmsJob;
use App\Models\Project;
use App\Models\SmsMessage;
use App\Repositories\SmsMessageRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SmsService
{
    public function __construct(private readonly SmsMessageRepository $smsMessages)
    {
    }

    /**
     * @param list<string> $phones
     * @return Collection<int, SmsMessage>
     */
    public function queue(Project $project, array $phones, string $message): Collection
    {
        return DB::transaction(function () use ($project, $phones, $message) {
            $created = collect();

            foreach ($phones as $phone) {
                $smsMessage = $this->smsMessages->createPending($project, $phone, $message);

                // Ensure records are committed before the job runs.
                SendSmsJob::dispatch($smsMessage->id)->afterCommit();

                $created->push($smsMessage);
            }

            return $created;
        });
    }
}
