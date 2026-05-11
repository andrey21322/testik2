<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Data\Subscription\SubscriptionData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Subscription\StoreSubscriptionRequest;
use App\Http\Requests\Subscription\UpdateSubscriptionRequest;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * @OA\Tag(name="Subscriptions", description="Rate alert subscription endpoints")
 */
class SubscriptionController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {}

    /**
     * @OA\Get(
     *   path="/api/v1/subscriptions",
     *   tags={"Subscriptions"},
     *   security={{"sanctum":{}}},
     *   summary="List user subscriptions",
     *   @OA\Response(response=200, description="Subscriptions list")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $subscriptions = $this->subscriptionService->getForUser($request->user());

        return response()->json(['data' => $subscriptions->toArray()]);
    }

    /**
     * @OA\Post(
     *   path="/api/v1/subscriptions",
     *   tags={"Subscriptions"},
     *   security={{"sanctum":{}}},
     *   summary="Create a new subscription",
     *   @OA\Response(response=201, description="Subscription created")
     * )
     */
    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        $data = SubscriptionData::from(array_merge(
            $request->validated(),
            ['user_id' => $request->user()->id],
        ));

        $subscription = $this->subscriptionService->create($request->user(), $data);

        return response()->json(['data' => $subscription->load(['bank'])->toArray()], 201);
    }

    /**
     * @OA\Put(
     *   path="/api/v1/subscriptions/{id}",
     *   tags={"Subscriptions"},
     *   security={{"sanctum":{}}},
     *   summary="Update a subscription",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Subscription updated")
     * )
     */
    public function update(UpdateSubscriptionRequest $request, Subscription $subscription): JsonResponse
    {
        $this->authorize('update', $subscription);

        $updated = $this->subscriptionService->update($subscription, $request->validated());

        return response()->json(['data' => $updated->toArray()]);
    }

    /**
     * @OA\Delete(
     *   path="/api/v1/subscriptions/{id}",
     *   tags={"Subscriptions"},
     *   security={{"sanctum":{}}},
     *   summary="Delete a subscription",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=204, description="Subscription deleted")
     * )
     */
    public function destroy(Request $request, Subscription $subscription): Response
    {
        $this->authorize('delete', $subscription);

        $this->subscriptionService->delete($subscription);

        return response()->noContent();
    }
}
