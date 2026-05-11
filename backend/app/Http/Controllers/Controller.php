<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * @OA\Info(
 *   version="1.0.0",
 *   title="Exchange Rate Monitor API",
 *   description="Real-time Ukrainian bank exchange rate monitoring API",
 *   @OA\Contact(email="support@exchange.local"),
 *   @OA\License(name="MIT")
 * )
 *
 * @OA\Server(
 *   url="/api",
 *   description="Local API"
 * )
 *
 * @OA\SecurityScheme(
 *   securityScheme="sanctum",
 *   type="http",
 *   scheme="bearer",
 *   bearerFormat="token"
 * )
 */
abstract class Controller
{
    use AuthorizesRequests;
}
