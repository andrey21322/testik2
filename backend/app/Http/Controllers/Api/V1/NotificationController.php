<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * @OA\Tag(name="Notifications", description="User notification endpoints")
 */
class NotificationController extends Controller
{
    /**
     * @OA\Get(
     *   path="/api/v1/notifications",
     *   tags={"Notifications"},
     *   security={{"sanctum":{}}},
     *   summary="List user notifications",
     *   @OA\Parameter(name="unread_only", in="query", @OA\Schema(type="boolean")),
     *   @OA\Response(response=200, description="Notifications list")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->notifications()
            ->orderByDesc('created_at');

        if ($request->boolean('unread_only')) {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(20);

        return response()->json($notifications);
    }

    /**
     * @OA\Post(
     *   path="/api/v1/notifications/{id}/read",
     *   tags={"Notifications"},
     *   security={{"sanctum":{}}},
     *   summary="Mark notification as read",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Marked as read")
     * )
     */
    public function markRead(Request $request, Notification $notification): JsonResponse
    {
        $this->authorize('update', $notification);

        $notification->markAsRead();

        return response()->json(['data' => $notification->toArray()]);
    }

    /**
     * @OA\Post(
     *   path="/api/v1/notifications/read-all",
     *   tags={"Notifications"},
     *   security={{"sanctum":{}}},
     *   summary="Mark all notifications as read",
     *   @OA\Response(response=200, description="All marked as read")
     * )
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'All notifications marked as read.']);
    }
}
