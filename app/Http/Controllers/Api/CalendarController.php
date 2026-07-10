<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $year = $request->integer('year', Carbon::now()->year);
        $month = $request->integer('month', Carbon::now()->month);

        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $tasks = Task::forUser(auth()->user())
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [$start, $end])
            ->with(['list', 'tags'])
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get()
            ->map(fn($task) => $this->formatTask($task));

        return response()->json([
            'year' => $year,
            'month' => $month,
            'tasks' => $tasks,
        ]);
    }

    public function day(string $date): JsonResponse
    {
        $day = Carbon::parse($date);

        $tasks = Task::forUser(auth()->user())
            ->whereDate('due_date', $day)
            ->with(['list', 'tags', 'subtasks'])
            ->orderBy('due_time')
            ->get()
            ->map(fn($task) => $this->formatTask($task));

        return response()->json([
            'date' => $day->format('Y-m-d'),
            'tasks' => $tasks,
        ]);
    }

    private function formatTask($task): array
    {
        $data = $task->toArray();
        $data['due_date'] = $task->due_date ? Carbon::parse($task->due_date)->format('Y-m-d') : null;
        $data['due_time'] = $task->due_time ? Carbon::parse($task->due_time)->format('H:i') : null;
        return $data;
    }
}
