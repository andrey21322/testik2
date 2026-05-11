<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ExchangeRateService;
use App\Support\Enums\Currency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

/**
 * @OA\Tag(name="Exchange Rates", description="Currency exchange rate endpoints")
 */
class ExchangeRateController extends Controller
{
    public function __construct(
        private readonly ExchangeRateService $rateService,
    ) {}

    /**
     * @OA\Get(
     *   path="/api/v1/rates/{currency}",
     *   tags={"Exchange Rates"},
     *   summary="Get latest rates for a currency across all banks",
     *   @OA\Parameter(name="currency", in="path", required=true, @OA\Schema(type="string", enum={"USD","EUR","GBP","CHF","PLN"})),
     *   @OA\Response(response=200, description="Exchange rates by bank")
     * )
     */
    public function forCurrency(string $currency): JsonResponse
    {
        $currency = Currency::from(strtoupper($currency));
        $rates    = $this->rateService->getRatesForCurrency($currency);

        return response()->json([
            'currency' => $currency->value,
            'data'     => $rates->map(fn ($r) => [
                'bank_id'    => $r->bank_id,
                'bank_name'  => $r->bank?->name,
                'bank_slug'  => $r->bank?->slug,
                'buy_rate'   => (float) $r->buy_rate,
                'sell_rate'  => (float) $r->sell_rate,
                'fetched_at' => $r->fetched_at,
            ])->values(),
        ]);
    }

    /**
     * @OA\Get(
     *   path="/api/v1/rates/{currency}/average",
     *   tags={"Exchange Rates"},
     *   summary="Get average buy/sell rate for a currency",
     *   @OA\Parameter(name="currency", in="path", required=true, @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="Average rates")
     * )
     */
    public function average(string $currency): JsonResponse
    {
        $currency = Currency::from(strtoupper($currency));
        $average  = $this->rateService->getAverageRates($currency);

        return response()->json(['data' => $average]);
    }

    /**
     * @OA\Get(
     *   path="/api/v1/rates/nbu",
     *   tags={"Exchange Rates"},
     *   summary="Get official NBU exchange rates",
     *   @OA\Response(response=200, description="NBU rates")
     * )
     */
    public function nbu(): JsonResponse
    {
        $rates = $this->rateService->getNbuRates();

        return response()->json(['data' => $rates]);
    }

    /**
     * @OA\Get(
     *   path="/api/v1/rates/{currency}/statistics",
     *   tags={"Exchange Rates"},
     *   summary="Get historical statistics for a currency",
     *   @OA\Parameter(name="currency", in="path", required=true, @OA\Schema(type="string")),
     *   @OA\Parameter(name="from", in="query", required=true, @OA\Schema(type="string", format="date")),
     *   @OA\Parameter(name="to", in="query", required=true, @OA\Schema(type="string", format="date")),
     *   @OA\Response(response=200, description="Statistics data")
     * )
     */
    public function statistics(Request $request, string $currency): JsonResponse
    {
        $validated = $request->validate([
            'from' => ['required', 'date', 'before_or_equal:today'],
            'to'   => ['required', 'date', 'after_or_equal:from', 'before_or_equal:today'],
        ]);

        $currency = Currency::from(strtoupper($currency));
        $stats    = $this->rateService->getStatistics($currency, $validated['from'], $validated['to']);

        return response()->json(['data' => $stats]);
    }

    /**
     * @OA\Get(
     *   path="/api/v1/rates",
     *   tags={"Exchange Rates"},
     *   summary="Get all current rates filtered",
     *   @OA\Parameter(name="currencies", in="query", @OA\Schema(type="string", example="USD,EUR")),
     *   @OA\Parameter(name="sort", in="query", @OA\Schema(type="string", enum={"buy_rate","sell_rate"})),
     *   @OA\Parameter(name="order", in="query", @OA\Schema(type="string", enum={"asc","desc"})),
     *   @OA\Response(response=200, description="Filtered rates")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $currencyFilter = $request->input('currencies')
            ? explode(',', strtoupper($request->input('currencies', '')))
            : Currency::codes();

        $result = [];

        foreach ($currencyFilter as $code) {
            try {
                $currency = Currency::from($code);
                $rates    = $this->rateService->getRatesForCurrency($currency);
                $average  = $this->rateService->getAverageRates($currency);

                $result[] = [
                    'currency' => $currency->value,
                    'label'    => $currency->label(),
                    'symbol'   => $currency->symbol(),
                    'average'  => $average,
                    'rates'    => $rates->map(fn ($r) => [
                        'bank_id'   => $r->bank_id,
                        'bank_name' => $r->bank?->name,
                        'bank_slug' => $r->bank?->slug,
                        'buy_rate'  => (float) $r->buy_rate,
                        'sell_rate' => (float) $r->sell_rate,
                        'fetched_at'=> $r->fetched_at,
                    ])->values(),
                ];
            } catch (\ValueError) {
                continue;
            }
        }

        return response()->json(['data' => $result]);
    }
}
