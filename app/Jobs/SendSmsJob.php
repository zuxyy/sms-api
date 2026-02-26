<?php

namespace App\Jobs;

use App\Enums\SmsStatus;
use App\Models\SmsMessage;
use App\Sms\Providers\SmsProviderFactory;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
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

        // Important: keep messages `pending` until final retry is exhausted.
        // If status is not pending, we assume another attempt already succeeded/failed.
        if ($smsMessage->status !== SmsStatus::Pending) {
            Log::info('SendSmsJob skipped (status not pending)', [
                'sms_message_id' => $smsMessage->id,
                'status' => $smsMessage->status?->value ?? (string) $smsMessage->status,
                'attempt' => $this->attempts(),
            ]);
            return;
        }

        try {
            $provider = $factory->make($smsMessage->provider);
            $result = $provider->send($smsMessage->project, $smsMessage->phone, $smsMessage->message);

            $smsMessage->provider_response = $result->providerResponse;
            $smsMessage->sent_at = now();
            $smsMessage->status = $result->success ? SmsStatus::Sent : SmsStatus::Pending;
            $smsMessage->save();

            Log::info('SMS send attempted', [
                'sms_message_id' => $smsMessage->id,
                'project_id' => $smsMessage->project_id,
                'provider' => $smsMessage->provider,
                'phone' => $this->maskPhone($smsMessage->phone),
                'success' => $result->success,
                'status' => $smsMessage->status->value,
                'attempt' => $this->attempts(),
            ]);

            if (!$result->success) {
                $this->handleRetryFailure($smsMessage, new Exception('Provider returned unsuccessful result'));
            }
        } catch (Exception $e) {
            $this->handleRetryFailure($smsMessage, $e);
        }
    }

    private function handleRetryFailure(SmsMessage $smsMessage, Exception $e): void
    {
        $attempt = $this->attempts();
        $tries = $this->tries;
        $isFinalAttempt = $attempt >= $tries;

        $smsMessage->provider_response = [
            'error' => $e->getMessage(),
            'attempt' => $attempt,
            'tries' => $tries,
        ];

        if ($isFinalAttempt) {
            $smsMessage->status = SmsStatus::Failed;
        }

        $smsMessage->save();

        Log::error('SMS send failed', [
            'sms_message_id' => $smsMessage->id,
            'project_id' => $smsMessage->project_id,
            'provider' => $smsMessage->provider,
            'phone' => $this->maskPhone($smsMessage->phone),
            'attempt' => $attempt,
            'tries' => $tries,
            'final' => $isFinalAttempt,
            'exception' => get_class($e),
            'message' => $e->getMessage(),
        ]);

        if (!$isFinalAttempt) {
            // Keep status pending so the next retry actually retries.
            throw $e;
        }
    }

    private function maskPhone(string $phone): string
    {
        if (preg_match('/^\\+998\\d{9}$/', $phone) !== 1) {
            return $phone;
        }

        return substr($phone, 0, 4).'*****'.substr($phone, -3);
    }
}
