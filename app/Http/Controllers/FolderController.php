<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FolderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $folders = Auth::user()
            ->folders()
            ->withCount('bookmarks')
            ->paginate($perPage);

        return response()->json([
            'data' => collect($folders->items())->map(fn (Folder $folder) => $this->formatFolder($folder))->values(),
            'links' => [
                'first' => $folders->url(1),
                'last' => $folders->url($folders->lastPage()),
                'prev' => $folders->previousPageUrl(),
                'next' => $folders->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $folders->currentPage(),
                'from' => $folders->firstItem(),
                'last_page' => $folders->lastPage(),
                'path' => $folders->path(),
                'per_page' => $folders->perPage(),
                'to' => $folders->lastItem(),
                'total' => $folders->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $folder = Auth::user()->folders()->create($validated);

        return response()->json(['data' => $this->formatFolder($folder)], 201);
    }

    public function show(int $id): JsonResponse
    {
        $folder = $this->findFolder($id);

        return response()->json(['data' => $this->formatFolder($folder)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $folder = $this->findFolder($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $folder->fill($validated);

        if ($folder->isDirty()) {
            $folder->save();
        }

        return response()->json(['data' => $this->formatFolder($folder)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $folder = $this->findFolder($id);
        $folder->delete();

        return response()->json(null, 204);
    }

    public function storeWeb(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Auth::user()->folders()->create($validated);

        return redirect()->route('dashboard')->with('success', __('Folder created successfully.'));
    }

    public function destroyWeb(Folder $folder)
    {
        $folder->delete();

        return redirect()->route('dashboard')->with('success', __('Folder deleted.'));
    }

    private function findFolder(int $id): Folder
    {
        $folder = Auth::user()->folders()->find($id);

        abort_unless($folder, 404);

        return $folder;
    }

    private function formatFolder(Folder $folder): array
    {
        return [
            'id' => $folder->id,
            'name' => $folder->name,
            'bookmarks_count' => $folder->bookmarks_count ?? $folder->bookmarks()->count(),
            'created_at' => $folder->created_at?->toJSON(),
            'updated_at' => $folder->updated_at?->toJSON(),
        ];
    }
}
