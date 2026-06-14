<?php

namespace App\Services;

use App\Models\CarteIdentite;
use App\Models\GameCharacter;
use App\Models\GroundLoot;
use App\Models\Inventory;
use App\Models\SpecialRaceEvent;
use App\Services\LykhanService;
use App\Services\SaigneService;

class DeathService
{
    // Les pièces de monnaie ne droppent pas (évite de vider les wallets au sol)
    const CURRENCY_KEYS = ['MON-001', 'MON-002', 'MON-003'];

    // Durée de vie du loot au sol avant disparition
    const LOOT_EXPIRE_HOURS = 72;

    // Fenêtre de résurrection (même durée)
    const RESURRECTION_WINDOW_HOURS = 72;

    // Identifiant interne pour la carte dans le JSON des loots
    const CARTE_ITEM_KEY = 'carte_identite';

    /**
     * Tue un personnage : drop son inventaire + une carte d'identité sur la carte.
     * Le joueur ne peut pas créer de nouveau personnage pendant RESURRECTION_WINDOW_HOURS.
     */
    public function killCharacter(GameCharacter $victim, ?GameCharacter $killer = null): void
    {
        $x = (float) ($victim->precise_x ?? $victim->x);
        $y = (float) ($victim->precise_y ?? $victim->y);

        // Crée la carte d'identité
        $carte = CarteIdentite::create([
            'dead_character_id'   => $victim->id,
            'dead_character_name' => $victim->name,
            'dead_character_race' => $victim->race?->name,
        ]);

        $this->dropInventory($victim, $x, $y, $carte);

        $victim->forceFill([
            'health'           => 0,
            'died_at'          => now(),
            'movement_ends_at' => null,
            'destination_x'    => null,
            'destination_y'    => null,
        ])->save();

        // Notifier les services spéciaux liés au tueur
        if ($killer) {
            app(SaigneService::class)->recordKill($killer, $victim);
            app(LykhanService::class)->recordNightKill($killer);
            app(LykhanService::class)->onFirstKill($killer);
        }

        $killerDesc = $killer ? " par {$killer->name}" : '';
        SpecialRaceEvent::log(
            'character_death',
            $victim,
            "{$victim->name} est mort{$killerDesc} en ({$x}, {$y}).",
            false
        );
    }

    /**
     * Vérifie si un utilisateur a un personnage mort dans la fenêtre de résurrection.
     * Si oui, il ne peut pas créer de nouveau personnage.
     */
    public function hasDeadCharacterInWindow(int $userId): bool
    {
        return GameCharacter::where('user_id', $userId)
            ->whereNotNull('died_at')
            ->where('died_at', '>', now()->subHours(self::RESURRECTION_WINDOW_HOURS))
            ->exists();
    }

    /**
     * Retourne le personnage mort en attente de résurrection pour un utilisateur.
     */
    public function getDeadCharacter(int $userId): ?GameCharacter
    {
        return GameCharacter::where('user_id', $userId)
            ->whereNotNull('died_at')
            ->where('died_at', '>', now()->subHours(self::RESURRECTION_WINDOW_HOURS))
            ->latest('died_at')
            ->first();
    }

    /**
     * Le joueur abandonne son personnage mort → autorise la création d'un nouveau.
     * La carte d'identité reste valide mais le rituel échouera (perso supprimé).
     */
    public function abandonDeadCharacter(GameCharacter $deadCharacter): void
    {
        // Marquer comme abandonné (died_at dans le passé hors fenêtre)
        $deadCharacter->forceFill([
            'died_at' => now()->subHours(self::RESURRECTION_WINDOW_HOURS + 1),
        ])->save();
    }

    /**
     * Ramasse un loot au sol.
     * Si le loot contient une carte d'identité, elle est transférée au ramasseur.
     * Retourne les items récupérés (incluant la carte si présente).
     */
    public function pickupLoot(GameCharacter $character, int $groundLootId): array
    {
        $loot = GroundLoot::findOrFail($groundLootId);

        if ($loot->isExpired()) {
            $loot->delete();
            throw new \RuntimeException('Ce loot a expiré.');
        }

        $x = (float) ($character->precise_x ?? $character->x);
        $y = (float) ($character->precise_y ?? $character->y);

        if (hypot((float) $loot->x - $x, (float) $loot->y - $y) > 0.5) {
            throw new \RuntimeException('Vous êtes trop loin pour ramasser ce loot.');
        }

        $pickedUp = [];

        foreach ($loot->items as $entry) {
            // Traitement spécial : carte d'identité
            if (($entry['item_key'] ?? '') === self::CARTE_ITEM_KEY) {
                $carteId = $entry['carte_identite_id'] ?? null;
                if ($carteId) {
                    $carte = CarteIdentite::find($carteId);
                    if ($carte && !$carte->isHeld() && !$carte->isConsumed()) {
                        $carte->forceFill([
                            'holder_character_id' => $character->id,
                            'held_since'          => now(),
                        ])->save();

                        $pickedUp[] = [
                            'type'                => 'carte_identite',
                            'item_name'           => "Carte d'identité de {$carte->dead_character_name}",
                            'dead_character_name' => $carte->dead_character_name,
                            'carte_identite_id'   => $carte->id,
                        ];
                    }
                }
                continue;
            }

            // Items normaux
            $itemId = $this->findItemIdByKey($entry['item_key'] ?? '');
            if (!$itemId) continue;

            $existing = Inventory::where('character_id', $character->id)
                ->where('item_id', $itemId)
                ->first();

            if ($existing) {
                $existing->increment('quantity', $entry['quantity']);
            } else {
                Inventory::create([
                    'character_id' => $character->id,
                    'item_id'      => $itemId,
                    'quantity'     => $entry['quantity'],
                    'quality'      => $entry['quality'] ?? 1,
                ]);
            }

            $pickedUp[] = $entry;
        }

        $loot->delete();

        return $pickedUp;
    }

    /** Retourne les cartes d'identité tenues par un personnage */
    public function getHeldCartes(GameCharacter $character): \Illuminate\Database\Eloquent\Collection
    {
        return CarteIdentite::where('holder_character_id', $character->id)
            ->whereNull('consumed_at')
            ->get();
    }

    /** Supprime les loots expirés */
    public function pruneExpired(): int
    {
        return GroundLoot::where('expires_at', '<', now())->delete();
    }

    // ─── PRIVÉ ─────────────────────────────────────────────────────────────────

    private function dropInventory(GameCharacter $victim, float $x, float $y, CarteIdentite $carte): void
    {
        $inventoryRows = Inventory::where('character_id', $victim->id)
            ->with('item')
            ->get()
            ->filter(fn ($inv) => !in_array($inv->item?->key, self::CURRENCY_KEYS, true))
            ->filter(fn ($inv) => ($inv->quantity ?? 0) > 0);

        // La carte est toujours dans le loot, même si l'inventaire est vide
        $carteEntry = [
            'item_key'          => self::CARTE_ITEM_KEY,
            'item_name'         => "Carte d'identité de {$victim->name}",
            'carte_identite_id' => $carte->id,
            'quantity'          => 1,
        ];

        $items = $inventoryRows->map(fn ($inv) => [
            'item_key'  => $inv->item->key,
            'item_name' => $inv->item->name,
            'quantity'  => $inv->quantity,
            'quality'   => $inv->quality ?? 1,
        ])->prepend($carteEntry)->values()->all();

        GroundLoot::create([
            'x'                       => $x,
            'y'                       => $y,
            'items'                   => $items,
            'dropped_by_character_id' => $victim->id,
            'dropped_by_name'         => $victim->name,
            'expires_at'              => now()->addHours(self::LOOT_EXPIRE_HOURS),
            'carte_identite_id'       => $carte->id,
        ]);

        if ($inventoryRows->isNotEmpty()) {
            Inventory::where('character_id', $victim->id)
                ->whereHas('item', fn ($q) => $q->whereNotIn('key', self::CURRENCY_KEYS))
                ->delete();
        }
    }

    private function findItemIdByKey(string $key): ?int
    {
        static $cache = [];
        if (!isset($cache[$key])) {
            $cache[$key] = \App\Models\Item::where('key', $key)->value('id');
        }
        return $cache[$key];
    }
}
