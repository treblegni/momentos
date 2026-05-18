<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $albums = Album::where('user_id', $request->user()->id)
            ->withCount('images')
            ->with('coverImage')
            ->latest()
            ->get();

        return response()->json($albums);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
        ]);

        $album = Album::create(['user_id' => $request->user()->id, ...$data]);
        $album->loadCount('images')->load('coverImage');

        return response()->json($album, 201);
    }

    public function show(Request $request, Album $album): JsonResponse
    {
        $this->authorize('view', $album);
        $album->load('images', 'coverImage');

        return response()->json($album);
    }

    public function update(Request $request, Album $album): JsonResponse
    {
        $this->authorize('update', $album);
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string|max:2000',
        ]);
        $album->update($data);

        return response()->json($album->fresh(['coverImage'])->loadCount('images'));
    }

    public function destroy(Request $request, Album $album): JsonResponse
    {
        $this->authorize('delete', $album);
        $album->delete();

        return response()->json(null, 204);
    }

    public function addImages(Request $request, Album $album): JsonResponse
    {
        $this->authorize('update', $album);
        $data = $request->validate(['image_ids' => 'required|array', 'image_ids.*' => 'integer']);

        $imageIds = Image::where('user_id', $request->user()->id)
            ->whereIn('id', $data['image_ids'])
            ->pluck('id');

        $album->images()->syncWithoutDetaching($imageIds->all());

        if (! $album->cover_image_id && $imageIds->isNotEmpty()) {
            $album->update(['cover_image_id' => $imageIds->first()]);
        }

        return response()->json(['added' => $imageIds->count()]);
    }

    public function removeImages(Request $request, Album $album): JsonResponse
    {
        $this->authorize('update', $album);
        $data = $request->validate(['image_ids' => 'required|array', 'image_ids.*' => 'integer']);

        $album->images()->detach($data['image_ids']);

        if ($album->cover_image_id && in_array($album->cover_image_id, $data['image_ids'])) {
            $newCover = $album->images()->first();
            $album->update(['cover_image_id' => $newCover?->id]);
        }

        return response()->json(null, 204);
    }
}
