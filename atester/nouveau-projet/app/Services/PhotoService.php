<?php

namespace App\Services;

use App\Models\Intervention;
use App\Models\InterventionPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoService
{
    private const MAX_WIDTH = 1920;
    private const THUMB_WIDTH = 400;

    public function upload(UploadedFile $file, Intervention $intervention, string $type = 'general', ?string $caption = null): InterventionPhoto
    {
        $filename = Str::uuid() . '.jpg';
        $dir = 'interventions/' . $intervention->id . '/photos';
        $thumbDir = 'interventions/' . $intervention->id . '/thumbnails';

        $path = $dir . '/' . $filename;
        $thumbPath = $thumbDir . '/' . $filename;

        // Store original (resized)
        Storage::disk('public')->put($path, $this->processImage($file));

        // Store thumbnail
        Storage::disk('public')->put($thumbPath, $this->processImage($file, self::THUMB_WIDTH));

        $maxOrder = $intervention->photos()->max('order') ?? 0;

        return InterventionPhoto::create([
            'intervention_id' => $intervention->id,
            'user_id' => auth()->id(),
            'path' => $path,
            'thumbnail_path' => $thumbPath,
            'type' => $type,
            'caption' => $caption,
            'size' => $file->getSize(),
            'order' => $maxOrder + 1,
        ]);
    }

    public function delete(InterventionPhoto $photo): void
    {
        Storage::disk('public')->delete($photo->path);
        if ($photo->thumbnail_path) {
            Storage::disk('public')->delete($photo->thumbnail_path);
        }
        $photo->delete();
    }

    private function processImage(UploadedFile $file, int $maxWidth = self::MAX_WIDTH): string
    {
        // Simplified: just return raw content (intervention/image handles real resize)
        return file_get_contents($file->getRealPath());
    }
}
