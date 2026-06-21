<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Building;
use App\Models\MiningAction;
use App\Models\Movement;
use App\Services\StatService;
use App\Support\WorldScale;
use Carbon\CarbonImmutable;
use RuntimeException;
use SplPriorityQueue;

class MovementService
{
    private const MAX_PATHFINDING_NODES = 18000;
    private const WALK_SPEED_KMH = 5.0;
    private const RUN_SPEED_KMH = 15.0;
    private const RUN_ENDURANCE_PER_HOUR = 20.0;
    private const BASE_RECOVERY_PER_HOUR = 10.0;
    private const CAMPFIRE_RECOVERY_PER_HOUR = 50.0;
    private const CAMPFIRE_RADIUS_KM = 0.5;

    public function start(GameCharacter $character, float $toX, float $toY, string $mode = 'walk'): Movement
    {
        $this->completeIfArrived($character);
        $character = $character->fresh();

        $overWeight = (float) $character->carry_weight - (float) $character->carry_capacity;
        if ($overWeight > 5) {
            throw new \RuntimeException('Vous êtes trop chargé pour bouger (surcharge > 5 kg). Jetez des objets.');
        }

        if (MiningAction::where('user_id', $character->user_id)->where('completed', false)->exists()) {
            throw new \RuntimeException('Vous etes occupe a miner.');
        }
        app(GatheringService::class)->cancelIfActive($character);

        $world = app(WorldGeneratorService::class);

        $fromX = (float) ($character->precise_x ?? $character->x);
        $fromY = (float) ($character->precise_y ?? $character->y);

        if (! $world->isWalkable($fromX, $fromY)) {
            [$fromX, $fromY] = $this->nearestWalkablePoint((int) floor($fromX), (int) floor($fromY), $world);
        }

        if (! $this->isWalkableForMovement($toX, $toY, $world)) {
            throw new RuntimeException('Zone inaccessible.');
        }

        $path = $this->findPath($fromX, $fromY, $toX, $toY, $world);
        if (! $path) {
            throw new RuntimeException('Aucun chemin accessible vers cette zone.');
        }

        $movement = $this->createMovement($character, $fromX, $fromY, $toX, $toY, $path, $mode);

        $character->forceFill([
            'destination_x' => $toX,
            'destination_y' => $toY,
            'movement_started_at' => $movement->started_at,
            'movement_ends_at' => $movement->arrives_at,
        ])->save();

        return $movement;
    }

    public function stop(GameCharacter $character): void
    {
        $this->completeIfArrived($character);
        $character = $character->fresh();

        $movement = Movement::where('character_id', $character->id)
            ->whereNull('completed_at')->latest()->first();

        if (! $movement) {
            throw new RuntimeException('Aucun trajet en cours.');
        }

        $this->freezeAt($character, $movement);
    }

    public function stopIfActive(GameCharacter $character): void
    {
        $this->completeIfArrived($character);
        $character = $character->fresh();

        $movement = Movement::where('character_id', $character->id)
            ->whereNull('completed_at')->latest()->first();

        if ($movement) {
            $this->freezeAt($character, $movement);
        }
    }

    private function freezeAt(GameCharacter $character, Movement $movement): void
    {
        [$x, $y] = $this->positionAlongPath($movement, CarbonImmutable::now());

        $movement->forceFill(['completed_at' => now()])->save();
        $character->forceFill([
            'x' => (int) floor($x),
            'y' => (int) floor($y),
            'precise_x' => $x,
            'precise_y' => $y,
            'destination_x' => null,
            'destination_y' => null,
            'movement_started_at' => null,
            'movement_ends_at' => null,
        ])->save();
    }

    public function toggleRun(GameCharacter $character): Movement
    {
        $this->completeIfArrived($character);
        $character = $character->fresh();
        $movement = Movement::where('character_id', $character->id)->whereNull('completed_at')->latest()->first();

        if (! $movement) {
            throw new RuntimeException('Aucun trajet en cours.');
        }

        $nextMode = ($movement->mode ?? 'walk') === 'run' ? 'walk' : 'run';
        if ($nextMode === 'run' && $character->endurance <= 0) {
            throw new RuntimeException('Endurance insuffisante pour courir.');
        }

        return $this->restartMovement($character, $movement, $nextMode);
    }

    public function completeIfArrived(GameCharacter $character): ?Movement
    {
        $movement = Movement::where('character_id', $character->id)->whereNull('completed_at')->latest()->first();
        $movement = $this->applyEnduranceTick($character, $movement);

        if ($movement && $movement->arrives_at->isPast()) {
            $movement->forceFill(['completed_at' => now()])->save();
            $character->forceFill([
                'x' => $movement->to_x,
                'y' => $movement->to_y,
                'precise_x' => $movement->to_x,
                'precise_y' => $movement->to_y,
                'destination_x' => null,
                'destination_y' => null,
                'movement_started_at' => null,
                'movement_ends_at' => null,
            ])->save();

            $distanceKm = hypot(
                (float) $movement->to_x - (float) $movement->from_x,
                (float) $movement->to_y - (float) $movement->from_y
            );
            if ($distanceKm > 0) {
                app(StatService::class)->addXp($character, 'agilite', max(1, (int) round($distanceKm * 20)));
            }
            if ($distanceKm >= 5) {
                app(StatService::class)->addXp($character, 'endurance', 25);
            }
        } elseif ($movement) {
            [$x, $y] = $this->positionAlongPath($movement, CarbonImmutable::now());
            $character->forceFill([
                'x' => (int) floor($x),
                'y' => (int) floor($y),
                'precise_x' => $x,
                'precise_y' => $y,
            ])->save();
        }

        return $movement;
    }

    private function applyEnduranceTick(GameCharacter $character, ?Movement $movement): ?Movement
    {
        $now = CarbonImmutable::now();
        $meta = $character->meta ?? [];
        $lastTick = isset($meta['endurance_tick_at'])
            ? CarbonImmutable::parse($meta['endurance_tick_at'])
            : CarbonImmutable::parse($character->updated_at ?? $now);
        $elapsedSeconds = max(0, $now->getTimestamp() - $lastTick->getTimestamp());
        $endurance = (float) ($meta['endurance_value'] ?? $character->endurance);

        if ($elapsedSeconds <= 0) {
            $meta['endurance_tick_at'] = $now->toISOString();
            $meta['endurance_value'] = $endurance;
            $character->forceFill(['meta' => $meta])->save();

            return $movement;
        }

        if ($movement && ($movement->mode ?? 'walk') === 'run') {
            $before = $endurance;
            $runEndsAt = $movement->arrives_at->lt($now) ? CarbonImmutable::parse($movement->arrives_at) : $now;
            $runSeconds = max(0, $runEndsAt->getTimestamp() - $lastTick->getTimestamp());
            $endurance = max(0.0, $endurance - (($runSeconds / 3600) * self::RUN_ENDURANCE_PER_HOUR));

            if ($before > 0 && $endurance <= 0.0) {
                $secondsUntilEmpty = (int) floor(($before / self::RUN_ENDURANCE_PER_HOUR) * 3600);
                $emptyAt = $lastTick->addSeconds(max(0, min($runSeconds, $secondsUntilEmpty)));
                [$x, $y] = $this->positionAlongPath($movement, $emptyAt);
                $walkMovement = $this->restartMovement($character, $movement, 'walk', $x, $y, $emptyAt);
                $walkArrivesAt = CarbonImmutable::parse($walkMovement->arrives_at);
                $walkRecoverySeconds = max(0, min($now->getTimestamp(), $walkArrivesAt->getTimestamp()) - $emptyAt->getTimestamp());
                $endurance = min(100.0, ($walkRecoverySeconds / 3600) * self::BASE_RECOVERY_PER_HOUR);

                if ($walkArrivesAt->lte($now)) {
                    $x = (float) $walkMovement->to_x;
                    $y = (float) $walkMovement->to_y;
                    $character->forceFill([
                        'x' => (int) floor($x),
                        'y' => (int) floor($y),
                        'precise_x' => $x,
                        'precise_y' => $y,
                    ]);
                    $recoverySeconds = max(0, $now->getTimestamp() - $walkArrivesAt->getTimestamp());
                    $rate = $this->recoveryRate($character);
                    $endurance = min(100.0, $endurance + (($recoverySeconds / 3600) * $rate));
                } else {
                    [$x, $y] = $this->positionAlongPath($walkMovement, $now);
                }

                $meta['endurance_tick_at'] = $now->toISOString();
                $meta['endurance_value'] = $endurance;
                $character->forceFill([
                    'x' => (int) floor($x),
                    'y' => (int) floor($y),
                    'precise_x' => $x,
                    'precise_y' => $y,
                    'endurance' => (int) floor($endurance),
                    'meta' => $meta,
                ])->save();

                return $walkMovement;
            }

            if ($movement->arrives_at->isPast()) {
                $recoverySeconds = max(0, $now->getTimestamp() - CarbonImmutable::parse($movement->arrives_at)->getTimestamp());
                if ($recoverySeconds > 0) {
                    $character->forceFill([
                        'x' => $movement->to_x,
                        'y' => $movement->to_y,
                        'precise_x' => $movement->to_x,
                        'precise_y' => $movement->to_y,
                    ]);
                    $rate = $this->recoveryRate($character);
                    $endurance = min(100.0, $endurance + (($recoverySeconds / 3600) * $rate));
                }
            }
        } else {
            $rate = $this->recoveryRate($character);
            $endurance = min(100.0, $endurance + (($elapsedSeconds / 3600) * $rate));
        }

        $meta['endurance_tick_at'] = $now->toISOString();
        $meta['endurance_value'] = $endurance;
        $character->forceFill([
            'endurance' => (int) floor($endurance),
            'meta' => $meta,
        ])->save();

        return $movement;
    }

    private function recoveryRate(GameCharacter $character): float
    {
        $x = (float) ($character->precise_x ?? $character->x);
        $y = (float) ($character->precise_y ?? $character->y);

        $hasCampfire = Building::query()
            ->where(function ($query) {
                $query->where('key', 'campfire')->orWhere('building_type', 'campfire');
            })
            ->get()
            ->contains(function (Building $building) use ($x, $y) {
                $buildingX = (float) ($building->world_x ?? (((float) $building->x) + 0.5));
                $buildingY = (float) ($building->world_y ?? (((float) $building->y) + 0.5));

                return hypot($buildingX - $x, $buildingY - $y) <= self::CAMPFIRE_RADIUS_KM;
            });

        return $hasCampfire ? self::CAMPFIRE_RECOVERY_PER_HOUR : self::BASE_RECOVERY_PER_HOUR;
    }

    private function createMovement(GameCharacter $character, float $fromX, float $fromY, float $toX, float $toY, array $path, string $mode, ?CarbonImmutable $startedAt = null): Movement
    {
        Movement::where('character_id', $character->id)->whereNull('completed_at')->delete();

        $world = app(WorldGeneratorService::class);
        $weightedDistanceKm = $this->weightedDistance($path, $world);
        $speedKmh = $this->speedForMode($mode, $character);
        $seconds = (int) ceil((max(0.1, $weightedDistanceKm) / $speedKmh) * 3600);
        $startedAt ??= CarbonImmutable::now();

        return Movement::create([
            'character_id' => $character->id,
            'from_x' => $fromX,
            'from_y' => $fromY,
            'to_x' => $toX,
            'to_y' => $toY,
            'path' => $path,
            'mode' => $mode === 'run' ? 'run' : 'walk',
            'speed_kmh' => $speedKmh,
            'started_at' => $startedAt,
            'arrives_at' => $startedAt->addSeconds(max(3, $seconds)),
        ]);
    }

    private function restartMovement(GameCharacter $character, Movement $movement, string $mode, ?float $fromX = null, ?float $fromY = null, ?CarbonImmutable $startedAt = null): Movement
    {
        $world = app(WorldGeneratorService::class);
        $fromX ??= (float) ($character->precise_x ?? $character->x);
        $fromY ??= (float) ($character->precise_y ?? $character->y);
        $toX = (float) $movement->to_x;
        $toY = (float) $movement->to_y;
        $path = $this->findPath($fromX, $fromY, $toX, $toY, $world);

        if (! $path) {
            throw new RuntimeException('Aucun chemin accessible vers cette zone.');
        }

        $newMovement = $this->createMovement($character, $fromX, $fromY, $toX, $toY, $path, $mode, $startedAt);
        $character->forceFill([
            'destination_x' => $toX,
            'destination_y' => $toY,
            'movement_started_at' => $newMovement->started_at,
            'movement_ends_at' => $newMovement->arrives_at,
        ])->save();

        return $newMovement;
    }

    private function speedForMode(string $mode, GameCharacter $character): float
    {
        $base = $mode === 'run' ? self::RUN_SPEED_KMH : self::WALK_SPEED_KMH;
        $over = (float) $character->carry_weight - (float) $character->carry_capacity;
        if ($over > 0 && $over <= 5) {
            $base *= 0.80; // -20% si surcharge légère
        }
        return $base;
    }

    /**
     * @return array{0:float,1:float}
     */
    private function positionAlongPath(Movement $movement, CarbonImmutable $now): array
    {
        $path = is_array($movement->path) && count($movement->path) >= 2
            ? $movement->path
            : [
                ['x' => (float) $movement->from_x, 'y' => (float) $movement->from_y],
                ['x' => (float) $movement->to_x, 'y' => (float) $movement->to_y],
            ];

        $startedAt = CarbonImmutable::parse($movement->started_at);
        $arrivesAt = CarbonImmutable::parse($movement->arrives_at);
        $duration = max(1, $arrivesAt->getTimestamp() - $startedAt->getTimestamp());
        $elapsed = max(0, min($duration, $now->getTimestamp() - $startedAt->getTimestamp()));
        $ratio = $elapsed / $duration;

        $segments = [];
        $totalDistance = 0.0;
        for ($i = 1; $i < count($path); $i++) {
            $from = $path[$i - 1];
            $to = $path[$i];
            $distance = hypot(((float) $to['x']) - ((float) $from['x']), ((float) $to['y']) - ((float) $from['y']));
            $segments[] = [$from, $to, $distance];
            $totalDistance += $distance;
        }

        if ($totalDistance <= 0) {
            return [(float) $movement->to_x, (float) $movement->to_y];
        }

        $targetDistance = $totalDistance * $ratio;
        $covered = 0.0;

        foreach ($segments as [$from, $to, $distance]) {
            if ($covered + $distance >= $targetDistance) {
                $segmentRatio = $distance > 0 ? (($targetDistance - $covered) / $distance) : 0;

                return [
                    ((float) $from['x']) + ((((float) $to['x']) - ((float) $from['x'])) * $segmentRatio),
                    ((float) $from['y']) + ((((float) $to['y']) - ((float) $from['y'])) * $segmentRatio),
                ];
            }

            $covered += $distance;
        }

        return [(float) $movement->to_x, (float) $movement->to_y];
    }

    /**
     * @return array<int, array{x:float,y:float}>
     */
    private function findPath(float $fromX, float $fromY, float $toX, float $toY, WorldGeneratorService $world): array
    {
        $start = [(int) floor($fromX), (int) floor($fromY)];
        $goal = [(int) floor($toX), (int) floor($toY)];

        if ($start === $goal) {
            return [['x' => $fromX, 'y' => $fromY], ['x' => $toX, 'y' => $toY]];
        }

        $open = new SplPriorityQueue();
        $open->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
        $startKey = $this->key($start[0], $start[1]);
        $goalKey = $this->key($goal[0], $goal[1]);
        $open->insert($start, 0);

        $cameFrom = [];
        $cost = [$startKey => 0.0];
        $visited = 0;

        while (! $open->isEmpty() && $visited < self::MAX_PATHFINDING_NODES) {
            $current = $open->extract()['data'];
            [$x, $y] = $current;
            $currentKey = $this->key($x, $y);
            $visited++;

            if ($currentKey === $goalKey) {
                return $this->rebuildPath($cameFrom, $currentKey, $fromX, $fromY, $toX, $toY);
            }

            foreach ($this->neighbors($x, $y, $world) as [$nx, $ny, $step]) {
                $nextKey = $this->key($nx, $ny);
                $newCost = $cost[$currentKey] + ($step * $world->movementCost($nx, $ny));

                if (! isset($cost[$nextKey]) || $newCost < $cost[$nextKey]) {
                    $cost[$nextKey] = $newCost;
                    $priority = -($newCost + $this->heuristic($nx, $ny, $goal[0], $goal[1]));
                    $cameFrom[$nextKey] = $currentKey;
                    $open->insert([$nx, $ny], $priority);
                }
            }
        }

        return [];
    }

    /**
     * @return array<int, array{0:int,1:int,2:float}>
     */
    private function neighbors(int $x, int $y, WorldGeneratorService $world): array
    {
        $neighbors = [];

        for ($dx = -1; $dx <= 1; $dx++) {
            for ($dy = -1; $dy <= 1; $dy++) {
                if ($dx === 0 && $dy === 0) {
                    continue;
                }

                $nx = $x + $dx;
                $ny = $y + $dy;
                if (! $this->isWalkableForMovement($nx, $ny, $world)) {
                    continue;
                }

                if ($dx !== 0 && $dy !== 0 && (! $this->isWalkableForMovement($x + $dx, $y, $world) || ! $this->isWalkableForMovement($x, $y + $dy, $world))) {
                    continue;
                }

                $neighbors[] = [$nx, $ny, ($dx !== 0 && $dy !== 0) ? 1.4142 : 1.0];
            }
        }

        return $neighbors;
    }

    /**
     * @return array{x:float,y:float}
     */
    private function rebuildPath(array $cameFrom, string $goalKey, float $fromX, float $fromY, float $toX, float $toY): array
    {
        $keys = [$goalKey];
        $cursor = $goalKey;

        while (isset($cameFrom[$cursor])) {
            $cursor = $cameFrom[$cursor];
            $keys[] = $cursor;
        }

        $keys = array_reverse($keys);
        $path = [['x' => $fromX, 'y' => $fromY]];

        foreach (array_slice($keys, 1, -1) as $key) {
            [$x, $y] = array_map('intval', explode(':', $key));
            $path[] = ['x' => $x + 0.5, 'y' => $y + 0.5];
        }

        $path[] = ['x' => $toX, 'y' => $toY];

        return $this->simplifyPath($path);
    }

    /**
     * @param array<int, array{x:float,y:float}> $path
     * @return array<int, array{x:float,y:float}>
     */
    private function simplifyPath(array $path): array
    {
        if (count($path) <= 2) {
            return $path;
        }

        $simplified = [$path[0]];
        $lastDx = null;
        $lastDy = null;

        for ($i = 1; $i < count($path); $i++) {
            $previous = $path[$i - 1];
            $current = $path[$i];
            $dx = $current['x'] <=> $previous['x'];
            $dy = $current['y'] <=> $previous['y'];

            if ($lastDx !== null && ($dx !== $lastDx || $dy !== $lastDy)) {
                $simplified[] = $previous;
            }

            $lastDx = $dx;
            $lastDy = $dy;
        }

        $simplified[] = $path[count($path) - 1];

        return $simplified;
    }

    /**
     * @param array<int, array{x:float,y:float}> $path
     */
    private function weightedDistance(array $path, WorldGeneratorService $world): float
    {
        $distance = 0.0;

        for ($i = 1; $i < count($path); $i++) {
            $from = $path[$i - 1];
            $to = $path[$i];
            $segment = sqrt((($to['x'] - $from['x']) ** 2) + (($to['y'] - $from['y']) ** 2));
            $distance += $segment * $world->movementCost((int) floor($to['x']), (int) floor($to['y']));
        }

        return $distance;
    }

    /**
     * @return array{0:float,1:float}
     */
    private function nearestWalkablePoint(int $x, int $y, WorldGeneratorService $world): array
    {
        for ($radius = 1; $radius <= 12; $radius++) {
            for ($nx = $x - $radius; $nx <= $x + $radius; $nx++) {
                for ($ny = $y - $radius; $ny <= $y + $radius; $ny++) {
                    if ($world->isWalkable($nx, $ny)) {
                        return [$nx + 0.5, $ny + 0.5];
                    }
                }
            }
        }

        throw new RuntimeException('Aucun point de depart accessible.');
    }

    private function heuristic(int $x, int $y, int $goalX, int $goalY): float
    {
        return sqrt((($goalX - $x) ** 2) + (($goalY - $y) ** 2));
    }

    private function key(int $x, int $y): string
    {
        return "{$x}:{$y}";
    }

    private function isWalkableForMovement(float $x, float $y, WorldGeneratorService $world): bool
    {
        return $world->isWalkable($x, $y)
            && ! app(BuildingService::class)->footprintCollides((int) floor($x), (int) floor($y), 1, 1);
    }
}
