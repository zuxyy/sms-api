<?php

namespace App\Jobs;

use App\Enums\SmsStatus;
use App\Models\SmsMessage;
use App\Sms\Providers\SmsProviderFactory;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $smsMessageId)
    {
    }

    public function handle(SmsProviderFactory $factory): void
    {
        $smsMessage = SmsMessage::query()
            ->with('project')
            ->find($this->smsMessageId);

        if (!$smsMessage) {
            return;
        }

        if ($smsMessage->status !== SmsStatus::Pending) {
            return;
        }

        try {
            $provider = $factory->make($smsMessage->provider);
            $result = $provider->send($smsMessage->project, $smsMessage->phone, $smsMessage->message);

            $smsMessage->provider_response = $result->providerResponse;
            $smsMessage->sent_at = now();
            $smsMessage->status = $result->success ? SmsStatus::Sent : SmsStatus::Failed;
            $smsMessage->save();
        } catch (Exception $e) {
            $smsMessage->provider_response = [
                'error' => $e->getMessage(),
                'type' => get_class($e),
            ];
            $smsMessage->status = SmsStatus::Failed;
            $smsMessage->save();

            throw $e;
        }
    }
}

