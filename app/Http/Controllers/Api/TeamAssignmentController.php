<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AssignManagerRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class TeamAssignmentController extends Controller
{
    /**
     * Закрепить менеджера за тимлидом
     */
    public function assignManager(AssignManagerRequest $request): JsonResponse
    {
        $manager = User::findOrFail($request->manager_id);
        $teamLead = User::findOrFail($request->team_lead_id);

        $manager->team_lead_id = $teamLead->id;
        $manager->save();

        return response()->json([
            'message' => 'Менеджер успешно закреплен за тимлидом',
            'manager' => $manager->load('teamLeader'),
            'team_lead' => $teamLead->load('managers'),
        ], 200);
    }

    /**
     * Открепить менеджера от тимлида
     */
    public function detachManager(User $manager): JsonResponse
    {
        // Проверка что пользователь действительно менеджер
        if (! $manager->isManager()) {
            return response()->json(['error' => 'Пользователь не является менеджером'], 422);
        }

        $manager->team_lead_id = null;
        $manager->save();

        return response()->json([
            'message' => 'Менеджер успешно откреплен',
            'manager' => $manager,
        ], 200);
    }

    /**
     * Обновить привязку менеджера к другому тимлиду
     */
    public function updateManagerAssignment(AssignManagerRequest $request, User $manager): JsonResponse
    {
        // Дополнительная проверка что пользователь менеджер
        if (! $manager->isManager()) {
            return response()->json(['error' => 'Пользователь не является менеджером'], 422);
        }

        $teamLead = User::findOrFail($request->team_lead_id);

        $manager->team_lead_id = $teamLead->id;
        $manager->save();

        return response()->json([
            'message' => 'Привязка менеджера успешно обновлена',
            'manager' => $manager->load('teamLeader'),
            'team_lead' => $teamLead->load('managers'),
        ], 200);
    }

    /**
     * Получить всех менеджеров тимлида
     */
    public function getTeamLeadManagers(User $teamLead): JsonResponse
    {
        if (! auth()->user()->isDepartmentHead()) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        if (! $teamLead->isTeamLead()) {
            return response()->json(['error' => 'Пользователь не является тимлидом'], 422);
        }

        $managers = $teamLead->managers()->with('teamLeader')->get();

        return response()->json([
            'team_lead' => $teamLead,
            'managers' => $managers,
        ], 200);
    }

    /**
     * Получить всех свободных менеджеров (без тимлида)
     */
    public function getAvailableManagers(): JsonResponse
    {
        if (! auth()->user()->isDepartmentHead()) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        $managers = User::availableManagers()->get();

        return response()->json([
            'available_managers' => $managers,
        ], 200);
    }
}
