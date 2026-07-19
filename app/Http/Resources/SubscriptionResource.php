<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Subscription */
class SubscriptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'status' => $this->status,
            'provider' => $this->provider,
            'provider_subscription_id' => $this->provider_subscription_id,
            'current_period_ends_at' => $this->current_period_ends_at,
            'canceled_at' => $this->canceled_at,
            'plan' => new PlanResource($this->whenLoaded('plan')),
        ];
    }
}
