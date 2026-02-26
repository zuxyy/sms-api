<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendSmsRequest;
use App\Http\Requests\SmsHistoryRequest;
use App\Http\Resources\SmsMessageResource;
use App\Models\Project;
use App\Repositories\SmsMessageRepository;
use App\Services\SmsService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class SmsController extends Controller
{
    public function __construct(
        private readonly SmsService $smsService,
        private readonly SmsMessageRepository $smsMessages,
    )
    {
    }

    public function send(SendSmsRequest $request): AnonymousResourceCollection
    {
        /** @var Project $project */
        $project = $request->attributes->get('project');

        $validated = $request->validated();

        $created = $this->smsService->queue(
            $project,
            $validated['phones'],
            $validated['message'],
        );

        return SmsMessageResource::collection($created)->additional([
            'message' => 'SMS queued.',
            'queued' => $created->count(),
        ])->response()->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function history(SmsHistoryRequest $request): AnonymousResourceCollection
    {
        /** @var Project $project */
        $project = $request->attributes->get('project');

        $query = $this->smsMessages->historyQuery($project);

        $validated = $request->validated();

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (isset($validated['phone'])) {
            $query->where('phone', $validated['phone']);
        }

        if (isset($validated['from_date'])) {
            $query->whereDate('created_at', '>=', $validated['from_date']);
        }

        if (isset($validated['to_date'])) {
            $query->whereDate('created_at', '<=', $validated['to_date']);
        }

        $perPage = (int) ($validated['per_page'] ?? 15);

        return SmsMessageResource::collection(
            $query->paginate($perPage)->appends($request->query())
        );
    }
}
