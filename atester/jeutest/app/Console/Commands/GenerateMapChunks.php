<?php

namespace App\Console\Commands;

use App\Support\WorldScale;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateMapChunks extends Command
{
    protected $signature = 'map:generate-chunks
        {--chunk-size= : Fallback square chunk size when image dimensions cannot be read}
        {--path=assets/maps/chunks : Directory inside public/ containing PNG chunks}
        {--output=assets/maps/map_chunks.json : Output JSON path inside public/}';

    protected $description = 'Scan public map PNG chunks and generate the map_chunks.json streaming manifest.';

    public function handle(): int
    {
        $chunkSize = (int) ($this->option('chunk-size') ?: 512);
        $chunkPath = public_path($this->option('path'));
        $outputPath = public_path($this->option('output'));

        if (! File::isDirectory($chunkPath)) {
            File::ensureDirectoryExists($chunkPath);
            $this->warn("Created missing directory: {$chunkPath}");
        }

        $chunks = collect(File::files($chunkPath))
            ->filter(fn ($file) => strtolower($file->getExtension()) === 'png')
            ->map(function ($file) use ($chunkSize) {
                $name = $file->getFilename();

                if (! preg_match('/^([A-Z])([1-9]|1[0-9]|2[0-6])\.png$/i', $name, $matches)) {
                    return null;
                }

                $gridY = ord(strtoupper($matches[1])) - ord('A');
                $gridX = ((int) $matches[2]) - 1;
                [$width, $height] = $this->imageSize($file->getPathname(), $chunkSize);

                return [
                    'file' => $name,
                    'grid_x' => $gridX,
                    'grid_y' => $gridY,
                    'x' => $gridX * WorldScale::KM_PER_CHUNK_X,
                    'y' => $gridY * WorldScale::KM_PER_CHUNK_Y,
                    'world_width' => WorldScale::KM_PER_CHUNK_X,
                    'world_height' => WorldScale::KM_PER_CHUNK_Y,
                    'pixel_width' => $width,
                    'pixel_height' => $height,
                    'width' => $width,
                    'height' => $height,
                ];
            })
            ->filter()
            ->sortBy(fn ($chunk) => sprintf('%02d-%02d', $chunk['grid_y'], $chunk['grid_x']))
            ->values();

        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, json_encode($chunks, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

        $this->info("Generated {$chunks->count()} chunks into {$outputPath}");

        return self::SUCCESS;
    }

    /**
     * @return array{0:int,1:int}
     */
    private function imageSize(string $path, int $fallback): array
    {
        $size = @getimagesize($path);

        if (! $size) {
            return [$fallback, $fallback];
        }

        return [(int) $size[0], (int) $size[1]];
    }
}
