<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\Task;
use App\Models\TaskList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:1|max:255',
        ]);

        $query = $request->q;
        $userId = auth()->id();

        $tasks = Task::forUser(auth()->user())
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->with(['list', 'tags'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $lists = TaskList::forUser(auth()->user())
            ->where('name', 'like', "%{$query}%")
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $tags = Tag::forUser(auth()->user())
            ->where('name', 'like', "%{$query}%")
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'tasks' => $tasks,
            'lists' => $lists,
            'tags' => $tags,
        ]);
    }
}
