<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class TaskService
{
    public function getUpcomingBaseQuery(User $user): Builder
    {
        $today = Carbon::today();

        return Task::forUser($user)
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', $today)
            ->orderBy('due_date')
            ->orderBy('due_time');
    }
}
