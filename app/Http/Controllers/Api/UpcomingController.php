<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TaskService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class UpcomingController extends Controller
{
    public function index(): JsonResponse
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $endDate = (clone $tomorrow)->addDays(7);

        $tasks = app(TaskService::class)->getUpcomingBaseQuery(auth()->user())
            ->with(['list', 'tags', 'subtasks'])
            ->get();

        return response()->json([
            'tomorrow' => $tasks->filter(fn($t) => Carbon::parse($t->due_date)->isTomorrow())->values(),
            'this_week' => $tasks->filter(function ($t) use ($tomorrow, $endDate) {
                $d = Carbon::parse($t->due_date);
                return $d->greaterThan($tomorrow) && $d->lessThanOrEqualTo($endDate);
            })->values(),
        ]);
    }
}
