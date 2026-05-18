<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Image;
use App\Models\Share;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShareController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'shareable_type' => 'required|in:image,album',
            'shareable_id' => 'required|integer',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $model = $data['shareable_type'] === 'image'
            ? Image::where('user_id', $request->user()->id)->findOrFail($data['shareable_id'])
            : Album::where('user_id', $request->user()->id)->findOrFail($data['shareable_id']);

        $share = Share::create([
            'shareable_type' => $model::class,
            'shareable_id' => $model->id,
            'token' => Str::random(64),
            'expires_at' => $data['expires_at'] ?? null,
        ]);

        return response()->json([
            'token' => $share->token,
            'url' => config('app.frontend_url').'/share/'.$share->token,
        ], 201);
    }

    public function destroy(Share $share): JsonResponse
    {
        $share->delete();
        return response()->json(null, 204);
    }

    public function show(string $token): JsonResponse
    {
        $share = Share::where('token', $token)->firstOrFail();

        if (! $share->isValid()) {
            return response()->json(['message' => 'This share link has expired.'], 410);
        }

        $shareable = $share->shareable;

        if ($shareable instanceof Image) {
            return response()->json(['type' => 'image', 'item' => $shareable]);
        }

        $shareable->load('images');
        return response()->json(['type' => 'album', 'item' => $shareable]);
    }
}
