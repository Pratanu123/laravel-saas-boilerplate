<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\SubscribeRequest;
use App\Http\Resources\PlanResource;
use App\Http\Resources\SubscriptionResource;
use App\Services\BillingService;
use Illuminate\Http\JsonResponse;

class BillingController extends Controller
{
    public function __construct(private readonly BillingService $billingService) {}

    public function plans(): JsonResponse
    {
        return response()->json([
            'data' => PlanResource::collection($this->billingService->listActivePlans()),
        ]);
    }

    public function current(): JsonResponse
    {
        $subscription = $this->billingService->currentSubscription();

        return response()->json([
            'data' => $subscription ? new SubscriptionResource($subscription) : null,
        ]);
    }

    public function subscribe(SubscribeRequest $request): JsonResponse
    {
        $subscription = $this->billingService->subscribe($request->validated('plan'));

        return response()->json([
            'message' => 'Subscription created',
            'data' => new SubscriptionResource($subscription->load('plan')),
        ], 201);
    }

    public function cancel(): JsonResponse
    {
        $subscription = $this->billingService->cancel();

        return response()->json([
            'message' => 'Subscription canceled',
            'data' => new SubscriptionResource($subscription),
        ]);
    }
}
