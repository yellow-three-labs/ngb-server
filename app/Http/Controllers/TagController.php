<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $tags = Auth::user()
            ->tags()
            ->withCount('bookmarks')
            ->paginate($perPage);

        return response()->json([
            'data' => collect($tags->items())->map(fn (Tag $tag) => $this->formatTag($tag))->values(),
            'links' => [
                'first' => $tags->url(1),
                'last' => $tags->url($tags->lastPage()),
                'prev' => $tags->previousPageUrl(),
                'next' => $tags->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $tags->currentPage(),
                'from' => $tags->firstItem(),
                'last_page' => $tags->lastPage(),
                'path' => $tags->path(),
                'per_page' => $tags->perPage(),
                'to' => $tags->lastItem(),
                'total' => $tags->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $tag = Auth::user()->tags()->create($validated);

        return response()->json(['data' => $this->formatTag($tag)], 201);
    }

    public function show(int $id): JsonResponse
    {
        $tag = $this->findTag($id);

        return response()->json(['data' => $this->formatTag($tag)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $tag = $this->findTag($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $tag->fill($validated);

        if ($tag->isDirty()) {
            $tag->save();
        }

        return response()->json(['data' => $this->formatTag($tag)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $tag = $this->findTag($id);
        $tag->delete();

        return response()->json(null, 204);
    }

    private function findTag(int $id): Tag
    {
        $tag = Auth::user()->tags()->find($id);

        abort_unless($tag, 404);

        return $tag;
    }

    private function formatTag(Tag $tag): array
    {
        return [
            'id' => $tag->id,
            'name' => $tag->name,
            'bookmarks_count' => $tag->bookmarks_count ?? $tag->bookmarks()->count(),
            'created_at' => $tag->created_at?->toJSON(),
            'updated_at' => $tag->updated_at?->toJSON(),
        ];
    }
}
