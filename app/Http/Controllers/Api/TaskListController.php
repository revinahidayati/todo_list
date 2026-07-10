<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskListRequest;
use App\Http\Requests\UpdateTaskListRequest;
use App\Models\TaskList;
use Illuminate\Http\JsonResponse;

class TaskListController extends Controller
{
    public function index(): JsonResponse
    {
        $lists = TaskList::forUser(auth()->user())
            ->withCount('tasks')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($lists);
    }

    public function store(StoreTaskListRequest $request): JsonResponse
    {
        $list = TaskList::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'color' => $request->color,
        ]);

        return response()->json($list, 201);
    }

    public function show(TaskList $taskList): JsonResponse
    {
        if ($taskList->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $taskList->load('tasks.subtasks', 'tasks.tags');

        return response()->json($taskList);
    }

    public function update(UpdateTaskListRequest $request, TaskList $taskList): JsonResponse
    {
        if ($taskList->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $taskList->update($request->only('name', 'color'));

        return response()->json($taskList);
    }

    public function destroy(TaskList $taskList): JsonResponse
    {
        if ($taskList->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $taskList->delete();

        return response()->json(null, 204);
    }
}
