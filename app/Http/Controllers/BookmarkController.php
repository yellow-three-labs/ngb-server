<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Folder;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $bookmarks = Auth::user()
            ->bookmarks()
            ->with(['folder', 'tags'])
            ->paginate($perPage);

        return response()->json([
            'data' => collect($bookmarks->items())->map(fn (Bookmark $bookmark) => $this->formatBookmark($bookmark))->values(),
            'links' => [
                'first' => $bookmarks->url(1),
                'last' => $bookmarks->url($bookmarks->lastPage()),
                'prev' => $bookmarks->previousPageUrl(),
                'next' => $bookmarks->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $bookmarks->currentPage(),
                'from' => $bookmarks->firstItem(),
                'last_page' => $bookmarks->lastPage(),
                'path' => $bookmarks->path(),
                'per_page' => $bookmarks->perPage(),
                'to' => $bookmarks->lastItem(),
                'total' => $bookmarks->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url'],
            'description' => ['nullable', 'string'],
            'folder_id' => ['nullable', 'exists:folders,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['required_with:tags', 'integer', 'exists:tags,id'],
        ]);

        $user = Auth::user();
        $tagIds = collect($validated['tags'] ?? [])->unique()->values()->all();

        $this->ensureFolderBelongsToUser($user->id, $validated['folder_id'] ?? null);
        $this->ensureTagsBelongToUser($user->id, $tagIds);

        $bookmark = $user->bookmarks()->create([
            'title' => $validated['title'],
            'url' => $validated['url'],
            'description' => $validated['description'] ?? null,
            'folder_id' => $validated['folder_id'] ?? null,
        ]);

        if ($tagIds !== []) {
            $bookmark->tags()->sync($tagIds);
        }

        $bookmark->load(['folder', 'tags']);

        return response()->json(['data' => $this->formatBookmark($bookmark)], 201);
    }

    public function show(int $id): JsonResponse
    {
        $bookmark = $this->findBookmark($id);

        return response()->json(['data' => $this->formatBookmark($bookmark)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $bookmark = $this->findBookmark($id);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'url' => ['sometimes', 'required', 'url'],
            'description' => ['nullable', 'string'],
            'folder_id' => ['nullable', 'exists:folders,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['required_with:tags', 'integer', 'exists:tags,id'],
        ]);

        $this->ensureFolderBelongsToUser(Auth::id(), $validated['folder_id'] ?? null);

        if (array_key_exists('tags', $validated)) {
            $tagIds = collect($validated['tags'] ?? [])->unique()->values()->all();
            $this->ensureTagsBelongToUser(Auth::id(), $tagIds);
            $bookmark->tags()->sync($tagIds);
        }

        $data = [];

        if (array_key_exists('title', $validated)) {
            $data['title'] = $validated['title'];
        }

        if (array_key_exists('url', $validated)) {
            $data['url'] = $validated['url'];
        }

        if (array_key_exists('description', $validated)) {
            $data['description'] = $validated['description'] ?? null;
        }

        if (array_key_exists('folder_id', $validated)) {
            $data['folder_id'] = $validated['folder_id'] ?? null;
        }

        $bookmark->fill($data);

        if ($bookmark->isDirty()) {
            $bookmark->save();
        }

        $bookmark->load(['folder', 'tags']);

        return response()->json(['data' => $this->formatBookmark($bookmark)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $bookmark = $this->findBookmark($id);
        $bookmark->delete();

        return response()->json(null, 204);
    }

    public function storeWeb(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'description' => 'nullable|string',
            'folder_id' => 'nullable|exists:folders,id,user_id,' . Auth::id(),
        ]);

        Auth::user()->bookmarks()->create($validated);

        return redirect()->route('dashboard')->with('success', __('Bookmark added successfully.'));
    }

    public function destroyWeb(Bookmark $bookmark)
    {
        $bookmark->delete();

        return redirect()->route('dashboard')->with('success', __('Bookmark deleted.'));
    }

    private function findBookmark(int $id): Bookmark
    {
        $bookmark = Auth::user()->bookmarks()->with(['folder', 'tags'])->find($id);

        abort_unless($bookmark, 404);

        return $bookmark;
    }

    private function formatBookmark(Bookmark $bookmark): array
    {
        return [
            'id' => $bookmark->id,
            'title' => $bookmark->title,
            'url' => $bookmark->url,
            'description' => $bookmark->description,
            'folder_id' => $bookmark->folder_id,
            'folder' => $bookmark->folder ? [
                'id' => $bookmark->folder->id,
                'name' => $bookmark->folder->name,
            ] : null,
            'tags' => collect($bookmark->tags)->map(fn ($tag) => [
                'id' => $tag->id,
                'name' => $tag->name,
            ])->values()->all(),
            'created_at' => $bookmark->created_at?->toJSON(),
            'updated_at' => $bookmark->updated_at?->toJSON(),
        ];
    }

    private function ensureFolderBelongsToUser(?int $userId, ?int $folderId): void
    {
        if ($userId === null || $folderId === null) {
            return;
        }

        $exists = Folder::where('id', $folderId)
            ->where('user_id', $userId)
            ->exists();

        abort_unless($exists, 403);
    }

    private function ensureTagsBelongToUser(?int $userId, array $tagIds): void
    {
        if ($userId === null || $tagIds === []) {
            return;
        }

        $ownedCount = Tag::where('user_id', $userId)
            ->whereIn('id', $tagIds)
            ->distinct()
            ->count();

        abort_unless($ownedCount === count($tagIds), 403);
    }
}
