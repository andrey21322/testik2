<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Bank\BankCollection;
use App\Http\Resources\Bank\BankDetailResource;
use App\Http\Resources\Bank\BankResource;
use App\Services\BankService;
use App\Services\BranchService;
use App\Services\ExchangeRateService;
use App\Support\Enums\Currency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @OA\Tag(name="Banks", description="Bank catalog endpoints")
 */
class BankController extends Controller
{
    public function __construct(
        private readonly BankService $bankService,
        private readonly ExchangeRateService $rateService,
        private readonly BranchService $branchService,
    ) {}

    /**
     * @OA\Get(
     *   path="/api/v1/banks",
     *   tags={"Banks"},
     *   summary="List all banks",
     *   @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *   @OA\Parameter(name="min_rating", in="query", @OA\Schema(type="number")),
     *   @OA\Parameter(name="sort", in="query", @OA\Schema(type="string", enum={"name","rating","created_at"})),
     *   @OA\Parameter(name="order", in="query", @OA\Schema(type="string", enum={"asc","desc"})),
     *   @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="List of banks")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'min_rating', 'sort', 'order']);
        $perPage = min((int) ($request->per_page ?? 15), 100);

        $banks = $this->bankService->paginate($perPage, $filters);

        return response()->json(new BankCollection($banks));
    }

    /**
     * @OA\Get(
     *   path="/api/v1/banks/{slug}",
     *   tags={"Banks"},
     *   summary="Get bank details by slug",
     *   @OA\Parameter(name="slug", in="path", required=true, @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="Bank details"),
     *   @OA\Response(response=404, description="Bank not found")
     * )
     */
    public function show(string $slug): JsonResponse
    {
        $bank = $this->bankService->findBySlug($slug);

        if (!$bank) {
            return response()->json(['message' => 'Bank not found.'], Response::HTTP_NOT_FOUND);
        }

        $rates    = $this->rateService->getRatesForBank($bank->id);
        $branches = $this->branchService->getBranchesForBank($bank->id);

        return response()->json(new BankDetailResource($bank, $rates, $branches));
    }

    /**
     * @OA\Get(
     *   path="/api/v1/banks/{slug}/branches",
     *   tags={"Banks"},
     *   summary="Get branches for a bank",
     *   @OA\Parameter(name="slug", in="path", required=true, @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="Branch list")
     * )
     */
    public function branches(string $slug): JsonResponse
    {
        $bank = $this->bankService->findBySlug($slug);

        if (!$bank) {
            return response()->json(['message' => 'Bank not found.'], Response::HTTP_NOT_FOUND);
        }

        $branches = $this->branchService->getBranchesForBank($bank->id);

        return response()->json(['data' => $branches->toArray()]);
    }

    /**
     * @OA\Get(
     *   path="/api/v1/banks/{slug}/rates",
     *   tags={"Banks"},
     *   summary="Get all current rates for a bank",
     *   @OA\Parameter(name="slug", in="path", required=true, @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="Current rates")
     * )
     */
    public function rates(string $slug): JsonResponse
    {
        $bank = $this->bankService->findBySlug($slug);

        if (!$bank) {
            return response()->json(['message' => 'Bank not found.'], Response::HTTP_NOT_FOUND);
        }

        $rates = $this->rateService->getRatesForBank($bank->id);

        return response()->json(['data' => $rates->toArray()]);
    }
}
