<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodayController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $today = Carbon::today();

        $totalTasks = Task::forUser(auth()->user())->count();
        $completedTasks = Task::forUser(auth()->user())->where('status', 'completed')->count();
        $overallProgress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $query = Task::forUser(auth()->user())
            ->whereDate('due_date', $today)
            ->with(['list', 'tags', 'subtasks']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        $sortField = $request->sort_by ?? 'created_at';
        $allowedSorts = ['title', 'priority', 'due_time', 'created_at'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, 'asc');
        }

        $tasks = $query->get();

        return response()->json([
            'tasks' => $tasks,
            'total' => $tasks->count(),
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'overall_progress' => $overallProgress,
        ]);
    }
}
