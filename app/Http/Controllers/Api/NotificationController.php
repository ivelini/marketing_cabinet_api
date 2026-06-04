<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationUpdateRequest;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Throwable;

class NotificationController extends Controller
{
    /**
     * Список уведомлений текущего пользователя
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();

        $notifications = Notification::with('account')
            ->where('user_id', $user->id)
            ->orderBy('status', 'asc')
            ->get();

        return response()->json([
            'data' => NotificationResource::collection($notifications),
        ]);
    }

    /**
     * Обновление уведомления (например, статус "прочитано")
     */
    public function update(NotificationUpdateRequest $request, Notification $notification): JsonResponse
    {
        $data = $request->validated();

        try {
            if (isset($data['status'])) {
                $notification->status = $data['status'];
                $notification->save();
            }
        } catch (Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'message' => 'Уведомление успешно обновлено',
            'data' => new NotificationResource($notification),
        ]);
    }
}
