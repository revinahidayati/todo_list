<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStickyNoteRequest;
use App\Http\Requests\UpdateStickyNoteRequest;
use App\Models\StickyNote;
use Illuminate\Http\JsonResponse;

class StickyNoteController extends Controller
{
    public function index(): JsonResponse
    {
        $notes = StickyNote::forUser(auth()->user())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($notes);
    }

    public function store(StoreStickyNoteRequest $request): JsonResponse
    {
        $note = StickyNote::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'color' => $request->color,
        ]);

        return response()->json($note, 201);
    }

    public function show(StickyNote $stickyNote): JsonResponse
    {
        if ($stickyNote->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json($stickyNote);
    }

    public function update(UpdateStickyNoteRequest $request, StickyNote $stickyNote): JsonResponse
    {
        if ($stickyNote->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $stickyNote->update($request->only('title', 'content', 'color'));

        return response()->json($stickyNote);
    }

    public function destroy(StickyNote $stickyNote): JsonResponse
    {
        if ($stickyNote->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $stickyNote->delete();

        return response()->json(null, 204);
    }
}
