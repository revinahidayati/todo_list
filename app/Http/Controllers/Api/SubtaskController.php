<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubtaskRequest;
use App\Http\Requests\UpdateSubtaskRequest;
use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class SubtaskController extends Controller
{
    public function index(Task $task): JsonResponse
    {
        if ($task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $subtasks = $task->subtasks()->orderBy('created_at', 'desc')->get();

        return response()->json($subtasks);
    }

    public function store(StoreSubtaskRequest $request): JsonResponse
    {
        $task = Task::findOrFail($request->task_id);

        if ($task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $subtask = Subtask::create([
            'task_id' => $request->task_id,
            'title' => $request->title,
        ]);

        return response()->json($subtask, 201);
    }

    public function update(UpdateSubtaskRequest $request, Subtask $subtask): JsonResponse
    {
        if ($subtask->task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $subtask->update($request->only('title', 'is_completed'));

        return response()->json($subtask);
    }

    public function destroy(Subtask $subtask): JsonResponse
    {
        if ($subtask->task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $subtask->delete();

        return response()->json(null, 204);
    }

    public function toggleComplete(Subtask $subtask): JsonResponse
    {
        if ($subtask->task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $subtask->update([
            'is_completed' => !$subtask->is_completed,
        ]);

        return response()->json($subtask);
    }
}
