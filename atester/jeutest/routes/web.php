<?php

use App\Http\Controllers\Api\GameApiController;
use App\Http\Controllers\Api\GuildController;
use App\Http\Controllers\Api\SpecialRaceController;
use App\Http\Controllers\Api\StatController;
use App\Http\Controllers\Api\MarketController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\TradeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('game') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/game', GameController::class)->name('game');

    Route::prefix('/api/game')->group(function () {
        Route::get('/state', [GameApiController::class, 'state']);
        Route::get('/map', [GameApiController::class, 'map']);
        Route::post('/move', [GameApiController::class, 'move']);
        Route::post('/move/toggle-run', [GameApiController::class, 'toggleRun']);
        Route::post('/move/stop', [GameApiController::class, 'stopMovement']);
        Route::post('/professions/select', [GameApiController::class, 'selectProfessions']);
        Route::post('/claims', [GameApiController::class, 'placeClaim']);
        Route::get('/claims/{claim}', [GameApiController::class, 'claim']);
        Route::post('/claims/{claim}/build', [GameApiController::class, 'buildClaim']);
        Route::get('/claims/{claim}/chest', [GameApiController::class, 'claimChest']);
        Route::post('/claims/{claim}/chest/deposit', [GameApiController::class, 'claimChestDeposit']);
        Route::post('/claims/{claim}/parcels', [GameApiController::class, 'claimCreateParcel']);
        Route::post('/claims/{claim}/parcels/{parcel}/assign', [GameApiController::class, 'claimAssignParcel']);
        Route::post('/claims/{claim}/parcels/{parcel}/revoke', [GameApiController::class, 'claimRevokeParcel']);
        // Armées
        Route::post('/armies', [GameApiController::class, 'createArmy']);
        Route::post('/armies/{army}/invite', [GameApiController::class, 'inviteToArmy']);
        Route::post('/armies/{army}/leave', [GameApiController::class, 'leaveArmy']);
        Route::post('/armies/{army}/promote', [GameApiController::class, 'promoteToOfficer']);
        Route::post('/armies/{army}/transfer-command', [GameApiController::class, 'transferCommand']);
        // Groupes militaires
        Route::post('/military-groups', [GameApiController::class, 'createMilitaryGroup']);
        Route::post('/military-groups/{group}/invite', [GameApiController::class, 'inviteToGroup']);
        Route::post('/military-groups/{group}/leave', [GameApiController::class, 'leaveMilitaryGroup']);
        Route::post('/military-groups/{group}/follow', [GameApiController::class, 'toggleFollowLeader']);
        Route::post('/military-groups/{group}/move', [GameApiController::class, 'orderGroupMove']);
        // Invitations militaires
        Route::get('/military/invitations', [GameApiController::class, 'militaryInvitations']);
        Route::post('/military/invitations/{invitation}/accept', [GameApiController::class, 'acceptMilitaryInvitation']);
        Route::post('/military/invitations/{invitation}/decline', [GameApiController::class, 'declineMilitaryInvitation']);
        // Combat
        Route::get('/military/observe/{group}', [GameApiController::class, 'observeGroup']);
        Route::post('/military/engage/{group}', [GameApiController::class, 'engageGroup']);
        Route::post('/military/ambush/{group}', [GameApiController::class, 'ambushGroup']);
        Route::post('/military/intercept/{group}', [GameApiController::class, 'interceptGroup']);
        // Prisonniers
        Route::get('/military/prisoners', [GameApiController::class, 'prisonerStatus']);
        Route::post('/military/prisoners/{prisoner}/release', [GameApiController::class, 'releasePrisoner']);
        Route::post('/military/prisoners/{prisoner}/loot', [GameApiController::class, 'lootPrisoner']);
        Route::post('/mine', [GameApiController::class, 'mine']);
        Route::post('/mine/search', [GameApiController::class, 'mineSearch']);
        Route::post('/gather', [GameApiController::class, 'gather']);
        Route::post('/craft', [GameApiController::class, 'craft']);
        Route::post('/build', [GameApiController::class, 'build']);
        Route::get('/buildings/{building}', [GameApiController::class, 'building']);
        Route::post('/buildings/{building}/transfer', [GameApiController::class, 'transferBuilding']);

        // Propriétés du joueur
        Route::get('/properties', [PropertyController::class, 'index']);

        // Marché
        Route::get('/wallet', [MarketController::class, 'wallet']);
        Route::get('/buildings/{building}/market', [MarketController::class, 'index']);
        Route::post('/buildings/{building}/market', [MarketController::class, 'store']);
        Route::post('/buildings/{building}/market/{listing}/buy', [MarketController::class, 'buy']);
        Route::post('/buildings/{building}/market/{listing}/cancel', [MarketController::class, 'cancel']);

        // Stats & races
        Route::get('/races', [StatController::class, 'races']);
        Route::post('/character/setup', [StatController::class, 'setup']);
        Route::get('/stats', [StatController::class, 'show']);
        Route::post('/stats/direction', [StatController::class, 'setDirection']);
        Route::post('/stats/combat-config', [StatController::class, 'setCombatConfig']);

        // Guildes
        Route::get('/guilds/{guild}', [GuildController::class, 'show']);
        Route::post('/guilds/{guild}/requests', [GuildController::class, 'request']);
        Route::post('/guilds/{guild}/requests/{joinRequest}/accept', [GuildController::class, 'acceptRequest']);
        Route::post('/guilds/{guild}/requests/{joinRequest}/refuse', [GuildController::class, 'refuseRequest']);
        Route::post('/guilds/{guild}/groups', [GuildController::class, 'createGroup']);
        Route::post('/guilds/{guild}/groups/{group}/members', [GuildController::class, 'assignToGroup']);
        Route::delete('/guilds/{guild}/groups/{group}/members/{member}', [GuildController::class, 'removeFromGroup']);
        Route::post('/guilds/{guild}/groups/{group}/members/{member}/leader', [GuildController::class, 'setGroupLeader']);
        Route::delete('/guilds/{guild}/members/{member}', [GuildController::class, 'kick']);

        // Inventaire
        Route::post('/inventory/drop', [GameApiController::class, 'dropInventory']);

        // Loot au sol
        Route::post('/ground-loot/pickup', [GameApiController::class, 'pickupLoot']);

        // Combat
        Route::post('/attack', [GameApiController::class, 'attack']);

        // Races spéciales : Saigné
        Route::get('/special/saigne/status', [SpecialRaceController::class, 'saigneStatus']);
        Route::post('/special/saigne/begin', [SpecialRaceController::class, 'saigneBegin']);
        Route::post('/special/saigne/grimoire', [SpecialRaceController::class, 'saigneReadGrimoire']);
        Route::post('/special/saigne/witness', [SpecialRaceController::class, 'saigneSetWitness']);
        Route::post('/special/saigne/confirm-pacte', [SpecialRaceController::class, 'saigneConfirmPacte']);
        Route::post('/special/saigne/pay-offering', [SpecialRaceController::class, 'saignePayOffering']);
        Route::post('/special/saigne/witness-pay', [SpecialRaceController::class, 'saigneWitnessPayOffering']);
        Route::post('/special/saigne/zone-tick', [SpecialRaceController::class, 'saigneZoneTick']);

        // Races spéciales : Obscurs-né
        Route::post('/special/obscur/initiate', [SpecialRaceController::class, 'obscurInitiate']);
        Route::post('/special/obscur/join', [SpecialRaceController::class, 'obscurJoin']);
        Route::post('/special/obscur/start', [SpecialRaceController::class, 'obscurStartEpreuve']);
        Route::post('/special/obscur/zone-tick', [SpecialRaceController::class, 'obscurZoneTick']);
        Route::get('/special/obscur/status', [SpecialRaceController::class, 'obscurStatus']);
        Route::post('/special/abandon-dead', [SpecialRaceController::class, 'abandonDeadCharacter']);

        // Lykhan
        Route::get('/special/lykhan/status', [SpecialRaceController::class, 'lykhanStatus']);
        Route::post('/special/lykhan/choose-type', [SpecialRaceController::class, 'lykhanChooseType']);
        Route::post('/special/lykhan/transform', [SpecialRaceController::class, 'lykhanTransform']);
        Route::post('/special/lykhan/revert', [SpecialRaceController::class, 'lykhanRevert']);

        // Échanges entre joueurs
        Route::post('/trades', [TradeController::class, 'initiate']);
        Route::get('/trades/{trade}', [TradeController::class, 'show']);
        Route::post('/trades/{trade}/slots', [TradeController::class, 'addSlot']);
        Route::delete('/trades/{trade}/slots/{slot}', [TradeController::class, 'removeSlot']);
        Route::post('/trades/{trade}/confirm', [TradeController::class, 'confirm']);
        Route::post('/trades/{trade}/cancel', [TradeController::class, 'cancel']);
    });
});
