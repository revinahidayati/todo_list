<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;

class TagController extends Controller
{
    public function index(): JsonResponse
    {
        $tags = Tag::forUser(auth()->user())
            ->withCount('tasks')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($tags);
    }

    public function store(StoreTagRequest $request): JsonResponse
    {
        $tag = Tag::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'color' => $request->color,
        ]);

        return response()->json($tag, 201);
    }

    public function show(Tag $tag): JsonResponse
    {
        if ($tag->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $tag->load('tasks');

        return response()->json($tag);
    }

    public function update(UpdateTagRequest $request, Tag $tag): JsonResponse
    {
        if ($tag->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $tag->update($request->only('name', 'color'));

        return response()->json($tag);
    }

    public function destroy(Tag $tag): JsonResponse
    {
        if ($tag->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $tag->delete();

        return response()->json(null, 204);
    }
}
