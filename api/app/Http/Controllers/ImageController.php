<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image as ImageProcessor;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ImageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $images = QueryBuilder::for(Image::class)
            ->where('user_id', $request->user()->id)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value) {
                    $query->where(function ($q) use ($value) {
                        $q->where('original_filename', 'like', "%{$value}%")
                          ->orWhere('description', 'like', "%{$value}%")
                          ->orWhereRaw("LOWER(exif_data::text) LIKE ?", ['%'.strtolower($value).'%']);
                    });
                }),
                AllowedFilter::exact('is_favorite'),
                AllowedFilter::exact('album_id', 'albums.id'),
            ])
            ->when($request->has('filter.album_id'), fn ($q) => $q->join('album_image', 'images.id', '=', 'album_image.image_id'))
            ->latest()
            ->paginate(50);

        return response()->json($images);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate(['image' => 'required|file|image|max:51200']); // 50 MB

        $file = $request->file('image');
        $userId = $request->user()->id;
        $uuid = Str::uuid();
        $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
        $storagePath = "originals/{$userId}/{$uuid}.{$ext}";
        $thumbnailPath = "thumbnails/{$userId}/{$uuid}.jpg";

        Storage::disk(config('filesystems.default'))->put(
            $storagePath,
            file_get_contents($file->getRealPath())
        );

        $img = ImageProcessor::read($file->getRealPath());
        $width = $img->width();
        $height = $img->height();
        $exif = $this->extractExif($file->getRealPath());

        $thumb = $img->scaleDown(width: 800, height: 800);
        $thumbData = $thumb->toJpeg(quality: 85);
        Storage::disk(config('filesystems.default'))->put($thumbnailPath, $thumbData);

        $image = Image::create([
            'user_id' => $userId,
            'storage_path' => $storagePath,
            'thumbnail_path' => $thumbnailPath,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'width' => $width,
            'height' => $height,
            'exif_data' => $exif ?: null,
        ]);

        return response()->json($image, 201);
    }

    public function show(Request $request, Image $image): JsonResponse
    {
        $this->authorize('view', $image);
        return response()->json($image);
    }

    public function update(Request $request, Image $image): JsonResponse
    {
        $this->authorize('update', $image);
        $data = $request->validate([
            'description' => 'sometimes|nullable|string|max:2000',
            'is_favorite' => 'sometimes|boolean',
        ]);
        $image->update($data);
        return response()->json($image->fresh());
    }

    public function destroy(Request $request, Image $image): JsonResponse
    {
        $this->authorize('delete', $image);
        Storage::disk(config('filesystems.default'))->delete([$image->storage_path, $image->thumbnail_path]);
        $image->delete();
        return response()->json(null, 204);
    }

    private function extractExif(string $path): array
    {
        if (! function_exists('exif_read_data')) {
            return [];
        }
        $raw = @exif_read_data($path);
        if (! $raw) {
            return [];
        }
        $keep = ['Make', 'Model', 'DateTimeOriginal', 'ExposureTime', 'FNumber', 'ISOSpeedRatings', 'FocalLength', 'GPSLatitude', 'GPSLongitude'];
        return array_intersect_key($raw, array_flip($keep));
    }
}
