<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\BranchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Branches", description="Bank branch geolocation endpoints")
 */
class BranchController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
    ) {}

    /**
     * @OA\Get(
     *   path="/api/v1/branches/nearby",
     *   tags={"Branches"},
     *   summary="Find branches near given coordinates",
     *   @OA\Parameter(name="lat", in="query", required=true, @OA\Schema(type="number")),
     *   @OA\Parameter(name="lng", in="query", required=true, @OA\Schema(type="number")),
     *   @OA\Parameter(name="radius", in="query", @OA\Schema(type="number", default=15)),
     *   @OA\Parameter(name="bank_id", in="query", @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Nearby branches")
     * )
     */
    public function nearby(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat'     => ['required', 'numeric', 'between:-90,90'],
            'lng'     => ['required', 'numeric', 'between:-180,180'],
            'radius'  => ['numeric', 'min:0.1', 'max:100'],
            'bank_id' => ['nullable', 'integer', 'exists:banks,id'],
        ]);

        $branches = $this->branchService->getNearby(
            lat:    (float) $validated['lat'],
            lng:    (float) $validated['lng'],
            radius: (float) ($validated['radius'] ?? 15.0),
            bankId: isset($validated['bank_id']) ? (int) $validated['bank_id'] : null,
        );

        return response()->json([
            'data' => $branches->map(fn ($b) => [
                'id'            => $b->id,
                'bank_id'       => $b->bank_id,
                'bank_name'     => $b->bank?->name,
                'bank_slug'     => $b->bank?->slug,
                'name'          => $b->name,
                'address'       => $b->address,
                'city'          => $b->city,
                'latitude'      => $b->latitude,
                'longitude'     => $b->longitude,
                'phone'         => $b->phone,
                'working_hours' => $b->working_hours,
                'distance_km'   => isset($b->distance) ? round((float) $b->distance, 2) : null,
            ])->values(),
        ]);
    }
}
