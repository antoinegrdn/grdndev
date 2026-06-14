<?php

namespace App\Services;

use App\Support\WorldScale;

class CollisionMapService
{
    /** @var array<string, array{image:\GdImage,width:int,height:int}|false> */
    private static array $cache = [];

    public function hasMapFor(float $x, float $y): bool
    {
        return $this->loadChunk($this->chunkNameFor($x, $y)) !== false;
    }

    public function isBlocked(float $x, float $y): bool
    {
        $chunk = $this->chunkNameFor($x, $y);
        $entry = $this->loadChunk($chunk);

        if ($entry === false) {
            return false;
        }

        [$gridX, $gridY] = $this->chunkGridFor($x, $y);
        $localX = $x - ($gridX * WorldScale::KM_PER_CHUNK_X);
        $localY = $y - ($gridY * WorldScale::KM_PER_CHUNK_Y);
        $pixelX = max(0, min($entry['width'] - 1, (int) floor(($localX / WorldScale::KM_PER_CHUNK_X) * $entry['width'])));
        $pixelY = max(0, min($entry['height'] - 1, (int) floor(($localY / WorldScale::KM_PER_CHUNK_Y) * $entry['height'])));
        $rgb = imagecolorat($entry['image'], $pixelX, $pixelY);

        return (($rgb >> 16) & 0xFF) === 0
            && (($rgb >> 8) & 0xFF) === 0
            && ($rgb & 0xFF) === 0;
    }

    private function chunkNameFor(float $x, float $y): string
    {
        [$gridX, $gridY] = $this->chunkGridFor($x, $y);

        if ($gridX < 0 || $gridX > 25 || $gridY < 0 || $gridY > 25) {
            return '';
        }

        return chr(ord('A') + $gridY).($gridX + 1).'.png';
    }

    /**
     * @return array{0:int,1:int}
     */
    private function chunkGridFor(float $x, float $y): array
    {
        return [
            (int) floor($x / WorldScale::KM_PER_CHUNK_X),
            (int) floor($y / WorldScale::KM_PER_CHUNK_Y),
        ];
    }

    /**
     * @return array{image:\GdImage,width:int,height:int}|false
     */
    private function loadChunk(string $chunk): array|false
    {
        if ($chunk === '') {
            return false;
        }

        if (array_key_exists($chunk, self::$cache)) {
            return self::$cache[$chunk];
        }

        $path = public_path("assets/maps/collisions/{$chunk}");
        if (! is_file($path)) {
            return self::$cache[$chunk] = false;
        }

        $image = @imagecreatefrompng($path);
        if (! $image) {
            return self::$cache[$chunk] = false;
        }

        if ($this->imageLooksEmpty($image)) {
            imagedestroy($image);

            return self::$cache[$chunk] = false;
        }

        return self::$cache[$chunk] = [
            'image' => $image,
            'width' => imagesx($image),
            'height' => imagesy($image),
        ];
    }

    private function imageLooksEmpty(\GdImage $image): bool
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $stepX = max(1, (int) floor($width / 24));
        $stepY = max(1, (int) floor($height / 16));

        for ($y = 0; $y < $height; $y += $stepY) {
            for ($x = 0; $x < $width; $x += $stepX) {
                $rgb = imagecolorat($image, $x, $y);
                if ((($rgb >> 16) & 0xFF) !== 0 || (($rgb >> 8) & 0xFF) !== 0 || ($rgb & 0xFF) !== 0) {
                    return false;
                }
            }
        }

        return true;
    }
}
