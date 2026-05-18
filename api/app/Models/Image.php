<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable(['user_id', 'storage_path', 'thumbnail_path', 'original_filename', 'mime_type', 'size_bytes', 'width', 'height', 'description', 'exif_data', 'is_favorite'])]
class Image extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'exif_data' => 'array',
            'is_favorite' => 'boolean',
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    protected $appends = ['url', 'thumbnail_url'];

    public function getUrlAttribute(): string
    {
        return Storage::disk(config('filesystems.default'))->url($this->storage_path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        $path = $this->thumbnail_path ?? $this->storage_path;
        return Storage::disk(config('filesystems.default'))->url($path);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function albums()
    {
        return $this->belongsToMany(Album::class)->withPivot('position')->withTimestamps();
    }
}
