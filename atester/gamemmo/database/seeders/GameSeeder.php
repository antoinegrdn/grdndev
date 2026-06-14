<?php

namespace Database\Seeders;

use App\Models\ResourceNode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameSeeder extends Seeder
{
    private const WORLD_SIZE  = 30000;
    private const NODE_COUNT  = 800;

    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        ResourceNode::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $nodes    = [];
        $attempts = 0;
        $maxAttempts = self::NODE_COUNT * 6;

        while (count($nodes) < self::NODE_COUNT && $attempts < $maxAttempts) {
            $attempts++;
            $x = mt_rand(0, self::WORLD_SIZE * 10) / 10;
            $y = mt_rand(0, self::WORLD_SIZE * 10) / 10;

            $nx = $x / self::WORLD_SIZE;
            $ny = $y / self::WORLD_SIZE;

            $biomeData = $this->getBiome($nx, $ny);
            if (!$biomeData['type']) continue; // eau → skip

            $nodes[] = [
                'type'         => $biomeData['type'],
                'biome'        => $biomeData['biome'],
                'pos_x'        => round($x, 1),
                'pos_y'        => round($y, 1),
                'quantity'     => mt_rand(60, 100),
                'max_quantity' => 100,
                'respawn_at'   => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }

        foreach (array_chunk($nodes, 200) as $chunk) {
            ResourceNode::insert($chunk);
        }

        $this->command->info(count($nodes) . ' nœuds générés sur une carte de 30×30 km.');
    }

    // ── Noise (identique au client JS) ──────────────────

    private function hash(int $x, int $y): float
    {
        $h = ($x * 374761393 + $y * 668265263) & 0x7FFFFFFF;
        $h = ($h ^ ($h >> 13)) & 0x7FFFFFFF;
        $h = ($h * 1274126177) & 0x7FFFFFFF;
        $h = ($h ^ ($h >> 16)) & 0x7FFFFFFF;
        return $h / 2147483647.0;
    }

    private function smoothstep(float $t): float
    {
        return $t * $t * (3 - 2 * $t);
    }

    private function lerp(float $a, float $b, float $t): float
    {
        return $a + ($b - $a) * $t;
    }

    private function valueNoise(float $x, float $y): float
    {
        $ix = (int) floor($x);
        $iy = (int) floor($y);
        $fx = $this->smoothstep($x - $ix);
        $fy = $this->smoothstep($y - $iy);

        return $this->lerp(
            $this->lerp($this->hash($ix, $iy),     $this->hash($ix + 1, $iy),     $fx),
            $this->lerp($this->hash($ix, $iy + 1), $this->hash($ix + 1, $iy + 1), $fx),
            $fy
        );
    }

    private function fbm(float $x, float $y, int $octaves = 5): float
    {
        $v = 0.0; $a = 0.5; $f = 1.0; $max = 0.0;
        for ($i = 0; $i < $octaves; $i++) {
            $v   += $this->valueNoise($x * $f, $y * $f) * $a;
            $max += $a;
            $a   *= 0.5;
            $f   *= 2.1;
        }
        return $v / $max;
    }

    private function getBiome(float $nx, float $ny): array
    {
        $border       = 0.07;
        $distFromEdge = min($nx, $ny, 1 - $nx, 1 - $ny);

        $e = $this->fbm($nx * 6, $ny * 6, 6);
        $m = $this->fbm($nx * 4 + 5.3, $ny * 4 + 9.1, 4);

        $adjustedE = $e * ($distFromEdge < $border ? $distFromEdge / $border : 1.0);

        if ($adjustedE < 0.28) return ['biome' => 'water',    'type' => null];
        if ($adjustedE < 0.33) return ['biome' => 'plain',    'type' => 'food'];   // plage
        if ($adjustedE > 0.82) return ['biome' => 'mountain', 'type' => 'stone'];  // montagne/neige
        if ($adjustedE > 0.65) return ['biome' => 'mountain', 'type' => 'stone'];  // highland

        if ($m > 0.62) return ['biome' => 'forest', 'type' => 'wood'];
        if ($m > 0.42) return ['biome' => 'forest', 'type' => 'wood'];
        if ($m > 0.25) return ['biome' => 'plain',  'type' => 'food'];
        return ['biome' => 'plain', 'type' => 'food'];
    }
}
