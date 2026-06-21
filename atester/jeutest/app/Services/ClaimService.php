<?php

namespace App\Services;

use App\Models\Claim;
use App\Models\ClaimInventory;
use App\Models\ClaimParcel;
use App\Models\GameCharacter;
use App\Models\GuildMember;
use App\Models\Item;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ClaimService
{
    private const LEVEL_SIZES = [1 => 5, 2 => 10, 3 => 15, 4 => 20, 5 => 30];

    public const LEVEL_NAMES = [
        1 => 'Camp', 2 => 'Hameau', 3 => 'Village',
        4 => 'Bourg', 5 => 'Ville', 6 => 'Cité', 7 => 'Capitale',
    ];

    public const MAX_PARCELS = [
        1 => 10, 2 => 30, 3 => 60, 4 => 120, 5 => 160, 6 => 200, 7 => 240,
    ];

    public const PARCEL_TYPES = ['maison', 'atelier', 'magasin', 'champ'];

    public function place(GameCharacter $character, float $x, float $y): Claim
    {
        app(MovementService::class)->completeIfArrived($character);

        if (Claim::where('owner_id', $character->user_id)->exists()) {
            throw new RuntimeException('Vous possedez deja un claim.');
        }

        $originX = (int) floor($x);
        $originY = (int) floor($y);
        $size = self::LEVEL_SIZES[1];
        $collisions = app(CollisionMapService::class);
        $mapResources = app(MapColorResourceService::class);
        $playerX = (float) ($character->precise_x ?? $character->x);
        $playerY = (float) ($character->precise_y ?? $character->y);

        if ($playerX < $originX || $playerX >= $originX + $size || $playerY < $originY || $playerY >= $originY + $size) {
            throw new RuntimeException('Vous devez etre dans la zone du claim pour le poser.');
        }

        for ($dx = 0; $dx < $size; $dx++) {
            for ($dy = 0; $dy < $size; $dy++) {
                $tileX = $originX + $dx;
                $tileY = $originY + $dy;
                $centerX = $tileX + 0.5;
                $centerY = $tileY + 0.5;
                if ($collisions->isBlocked($centerX, $centerY) || $mapResources->biomeFor($centerX, $centerY)['key'] === 'water') {
                    throw new RuntimeException('Terrain invalide pour poser le claim.');
                }
            }
        }

        $claim = Claim::create([
            'owner_id' => $character->user_id,
            'name' => 'Claim de '.$character->name,
            'level' => 1,
            'x' => $originX,
            'y' => $originY,
            'width_tiles' => $size,
            'height_tiles' => $size,
        ]);

        // Donner le titre de maire au fondateur
        $titreMaire = Item::where('key', 'DOC-099')->first();
        if ($titreMaire) {
            app(InventoryService::class)->add($character, $titreMaire, 1);
        }

        return $claim;
    }

    public function build(GameCharacter $character, Claim $claim, string $recipeKey): Claim
    {
        if ((int) $claim->owner_id !== (int) $character->user_id) {
            throw new RuntimeException('Seul le chef du claim peut lancer une construction.');
        }

        $this->assertInClaim($character, $claim);

        return DB::transaction(function () use ($claim, $recipeKey) {
            $recipe = Recipe::with(['ingredients.item'])->where('key', $recipeKey)->where('type', 'building')->firstOrFail();
            $key = $recipe->result_building_key;
            $definition = BuildingService::DEFINITIONS[$key] ?? null;

            if (! $definition) {
                throw new RuntimeException('Batiment invalide.');
            }

            // Un seul coffre de chantier par claim
            if ($key === 'chest' && $claim->hasChest()) {
                throw new RuntimeException('Ce claim possède déjà un coffre de chantier.');
            }

            // Le premier coffre peut être construit sans matériaux du coffre
            $isFirstChest = $key === 'chest' && ! $claim->hasChest();

            if (! $isFirstChest) {
                if (! $claim->hasChest()) {
                    throw new RuntimeException('Construisez d\'abord un coffre de chantier dans le claim.');
                }

                foreach ($recipe->ingredients as $ingredient) {
                    $available = ClaimInventory::where('claim_id', $claim->id)
                        ->where('item_id', $ingredient->item->id)
                        ->sum('quantity');
                    if ($available < $ingredient->quantity) {
                        throw new RuntimeException("Ressource manquante dans le coffre : {$ingredient->item->name} ({$available}/{$ingredient->quantity}).");
                    }
                }

                foreach ($recipe->ingredients as $ingredient) {
                    $remaining = $ingredient->quantity;
                    $stacks = ClaimInventory::where('claim_id', $claim->id)
                        ->where('item_id', $ingredient->item->id)
                        ->lockForUpdate()
                        ->get();
                    foreach ($stacks as $stack) {
                        $take = min($remaining, $stack->quantity);
                        $stack->quantity -= $take;
                        $remaining -= $take;
                        $stack->quantity > 0 ? $stack->save() : $stack->delete();
                        if ($remaining <= 0) break;
                    }
                }
            }

            $used = $this->usedArea($claim);
            $area = $definition['width'] * $definition['height'];
            $capacity = $claim->width_tiles * $claim->height_tiles;
            if ($used + $area > $capacity) {
                throw new RuntimeException('Capacite du claim insuffisante.');
            }

            $claim->buildings()->create([
                'building_type' => $key,
                'name' => $definition['name'],
                'level' => 1,
                'width_tiles' => $definition['width'],
                'height_tiles' => $definition['height'],
                'durability' => $definition['durability'],
                'max_durability' => $definition['durability'],
                'storage_kg' => $definition['slots'],
            ]);

            return $claim->fresh('buildings');
        });
    }

    public function depositToChest(GameCharacter $character, Claim $claim, string $itemKey, int $quantity): void
    {
        if (! $claim->hasChest()) {
            throw new RuntimeException('Aucun coffre de chantier dans ce claim. Le chef doit d\'abord en construire un.');
        }

        $this->assertInClaim($character, $claim);
        $this->assertGuildMemberOrOwner($character, $claim);

        $item = Item::where('key', $itemKey)->firstOrFail();
        $inv  = app(InventoryService::class);

        if (! $inv->has($character, $item, $quantity)) {
            throw new RuntimeException("Vous n'avez pas assez de {$item->name}.");
        }

        DB::transaction(function () use ($character, $claim, $item, $quantity, $inv) {
            $inv->remove($character, $item, $quantity);

            $stack = ClaimInventory::firstOrNew([
                'claim_id' => $claim->id,
                'item_id'  => $item->id,
            ]);
            $stack->quantity = ($stack->quantity ?? 0) + $quantity;
            $stack->save();
        });
    }

    public function chestSummary(Claim $claim): array
    {
        return $claim->inventory()
            ->with('item')
            ->get()
            ->map(fn ($stack) => [
                'item'     => $stack->item->name,
                'key'      => $stack->item->key,
                'quantity' => $stack->quantity,
                'weight'   => $stack->item->weight,
            ])
            ->values()
            ->all();
    }

    private function assertInClaim(GameCharacter $character, Claim $claim): void
    {
        $px = (float) ($character->precise_x ?? $character->x);
        $py = (float) ($character->precise_y ?? $character->y);

        if (
            $px < (float) $claim->x || $px > (float) $claim->x + (float) $claim->width_tiles ||
            $py < (float) $claim->y || $py > (float) $claim->y + (float) $claim->height_tiles
        ) {
            throw new RuntimeException('Vous devez être dans le claim pour effectuer cette action.');
        }
    }

    public function isGuildMemberOf(int $characterId, Claim $claim): bool
    {
        $ownerChar = GameCharacter::where('user_id', $claim->owner_id)->whereNull('died_at')->first();
        if (! $ownerChar) return false;

        $claimGuildId = GuildMember::where('character_id', $ownerChar->id)->value('guild_id');
        if (! $claimGuildId) return false;

        return GuildMember::where('character_id', $characterId)
            ->where('guild_id', $claimGuildId)
            ->exists();
    }

    private function assertGuildMemberOrOwner(GameCharacter $character, Claim $claim): void
    {
        if ((int) $claim->owner_id === (int) $character->user_id) {
            return;
        }

        // Parcelle assignée → accès au coffre
        if ($this->hasParcelAccess($character, $claim)) {
            return;
        }

        $ownerChar = GameCharacter::where('user_id', $claim->owner_id)->whereNull('died_at')->first();
        if (! $ownerChar) {
            throw new RuntimeException('Le propriétaire du claim est introuvable.');
        }

        $claimGuildId = GuildMember::where('character_id', $ownerChar->id)->value('guild_id');
        if (! $claimGuildId) {
            throw new RuntimeException('Ce claim n\'est pas affilié à une guilde.');
        }

        $isMember = GuildMember::where('character_id', $character->id)
            ->where('guild_id', $claimGuildId)
            ->exists();

        if (! $isMember) {
            throw new RuntimeException('Vous devez être membre de la guilde de ce claim pour déposer des matériaux.');
        }
    }

    public function hasParcelAccess(GameCharacter $character, Claim $claim): bool
    {
        return ClaimParcel::where('claim_id', $claim->id)
            ->where('owner_id', $character->user_id)
            ->exists();
    }

    /**
     * Bonus de récolte accordé par une parcelle atelier/champ dans un claim
     * autour de la position (px, py). Retourne un multiplicateur (ex: 1.20).
     */
    public function gatherBonusMultiplier(GameCharacter $character, float $px, float $py): float
    {
        $bonusByType = ['atelier' => 0.20, 'champ' => 0.15];

        $nearbyClaims = Claim::where('owner_id', '!=', null)
            ->whereBetween('x', [$px - 30, $px + 30])
            ->whereBetween('y', [$py - 30, $py + 30])
            ->pluck('id');

        if ($nearbyClaims->isEmpty()) return 1.0;

        $parcel = ClaimParcel::whereIn('claim_id', $nearbyClaims)
            ->where('owner_id', $character->user_id)
            ->whereIn('type', array_keys($bonusByType))
            ->first();

        if (! $parcel) return 1.0;

        $claim = Claim::find($parcel->claim_id);
        if (! $claim) return 1.0;

        // Vérifie que px/py est dans le claim
        if ($px < (float) $claim->x || $px > (float) $claim->x + (float) $claim->width_tiles ||
            $py < (float) $claim->y || $py > (float) $claim->y + (float) $claim->height_tiles) {
            return 1.0;
        }

        return 1.0 + ($bonusByType[$parcel->type] ?? 0.0);
    }

    public function createParcel(GameCharacter $character, Claim $claim, string $type): ClaimParcel
    {
        if ((int) $claim->owner_id !== (int) $character->user_id) {
            throw new RuntimeException('Seul le chef du claim peut créer des parcelles.');
        }

        if (! in_array($type, self::PARCEL_TYPES, true)) {
            throw new RuntimeException('Type de parcelle invalide.');
        }

        $max = self::MAX_PARCELS[$claim->level] ?? 10;
        $current = ClaimParcel::where('claim_id', $claim->id)->count();

        if ($current >= $max) {
            throw new RuntimeException("Ce claim ne peut pas avoir plus de {$max} parcelles (niveau {$claim->level}).");
        }

        return ClaimParcel::create([
            'claim_id' => $claim->id,
            'owner_id' => null,
            'type'     => $type,
        ]);
    }

    public function assignParcel(GameCharacter $chief, ClaimParcel $parcel, string $characterName): ClaimParcel
    {
        $parcel->load('claim');

        if ((int) $parcel->claim->owner_id !== (int) $chief->user_id) {
            throw new RuntimeException('Seul le chef du claim peut attribuer des parcelles.');
        }

        if ($parcel->owner_id !== null) {
            throw new RuntimeException('Cette parcelle est déjà attribuée.');
        }

        $target = GameCharacter::where('name', $characterName)->whereNull('died_at')->first();
        if (! $target) {
            throw new RuntimeException("Personnage introuvable : {$characterName}.");
        }

        $parcel->forceFill(['owner_id' => $target->user_id])->save();

        return $parcel->fresh('owner');
    }

    public function revokeParcel(GameCharacter $chief, ClaimParcel $parcel): void
    {
        $parcel->load('claim');

        if ((int) $parcel->claim->owner_id !== (int) $chief->user_id) {
            throw new RuntimeException('Seul le chef du claim peut révoquer des parcelles.');
        }

        $parcel->forceFill(['owner_id' => null])->save();
    }

    public function usedArea(Claim $claim): int
    {
        return (int) $claim->buildings->sum(fn ($building) => $building->width_tiles * $building->height_tiles);
    }

    public function payload(Claim $claim, int $viewerUserId, ?int $viewerCharacterId = null): array
    {
        $claim->loadMissing(['owner', 'buildings', 'parcels.owner']);
        $capacity = $claim->width_tiles * $claim->height_tiles;
        $used = $this->usedArea($claim);
        $hasChest = $claim->hasChest();
        $isOwner = (int) $claim->owner_id === $viewerUserId;
        $isGuildMember = ! $isOwner && $viewerCharacterId
            ? $this->isGuildMemberOf($viewerCharacterId, $claim)
            : false;

        return [
            'id'              => $claim->id,
            'owned'           => $isOwner,
            'is_guild_member' => $isGuildMember,
            'viewer_role'     => $isOwner ? 'chief' : ($isGuildMember ? 'member' : 'visitor'),
            'owner_id'        => $claim->owner_id,
            'owner'       => $claim->owner?->name ?? 'Joueur',
            'name'        => $claim->name,
            'level'       => $claim->level,
            'x'           => (float) $claim->x,
            'y'           => (float) $claim->y,
            'width_tiles' => $claim->width_tiles,
            'height_tiles'=> $claim->height_tiles,
            'used_area'   => $used,
            'capacity'    => $capacity,
            'has_chest'    => $hasChest,
            'chest'        => $hasChest ? $this->chestSummary($claim) : [],
            'parcel_types' => self::PARCEL_TYPES,
            'max_parcels'  => self::MAX_PARCELS[$claim->level] ?? 10,
            'level_name'   => self::LEVEL_NAMES[$claim->level] ?? 'Camp',
            'parcels'      => $claim->parcels->map(fn ($p) => [
                'id'         => $p->id,
                'type'       => $p->type,
                'owner_id'   => $p->owner_id,
                'owner_name' => $p->owner?->name ?? null,
            ])->values(),
            'buildings'   => $claim->buildings->map(fn ($building) => [
                'id'            => $building->id,
                'building_type' => $building->building_type,
                'name'          => $building->name,
                'level'         => $building->level,
                'width_tiles'   => $building->width_tiles,
                'height_tiles'  => $building->height_tiles,
                'durability'    => $building->durability,
                'max_durability'=> $building->max_durability,
                'storage_slots' => $building->storage_slots,
            ])->values(),
        ];
    }
}
