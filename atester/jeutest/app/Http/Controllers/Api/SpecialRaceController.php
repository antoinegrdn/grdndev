<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarteIdentite;
use App\Models\GameCharacter;
use App\Models\ObscurRitual;
use App\Services\CharacterService;
use App\Services\DeathService;
use App\Services\LykhanService;
use App\Services\ObscurService;
use App\Services\SaigneService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SpecialRaceController extends Controller
{
    public function __construct(
        private SaigneService $saigne,
        private ObscurService $obscur,
        private LykhanService $lykhan,
    ) {}

    // ─── SAIGNÉ : RITUEL ───────────────────────────────────────────────────────

    public function saigneStatus(Request $request): JsonResponse
    {
        $character = $this->character($request);
        return response()->json($this->saigne->statusForCharacter($character));
    }

    public function saigneBegin(Request $request): JsonResponse
    {
        $character = $this->character($request);
        try {
            $ritual = $this->saigne->beginRitual($character);
            return response()->json(['message' => 'Rituel commencé.', 'phase' => $ritual->phase]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function saigneReadGrimoire(Request $request): JsonResponse
    {
        $character = $this->character($request);
        try {
            $this->saigne->readGrimoire($character);
            return response()->json(['message' => 'Grimoire lu. Trouvez un témoin Saigné.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function saigneSetWitness(Request $request): JsonResponse
    {
        $data      = $request->validate(['witness_id' => 'required|integer']);
        $character = $this->character($request);
        $witness   = GameCharacter::findOrFail($data['witness_id']);

        try {
            $this->saigne->setPacteWitness($character, $witness);
            return response()->json(['message' => 'Témoin désigné. En attente de sa confirmation.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Le témoin confirme le pacte (appelé depuis SON compte) */
    public function saigneConfirmPacte(Request $request): JsonResponse
    {
        $character = $this->character($request);
        try {
            $this->saigne->confirmPacte($character);
            return response()->json(['message' => 'Pacte confirmé. Procédez à l\'offrande.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Le candidat paie 200 or */
    public function saignePayOffering(Request $request): JsonResponse
    {
        $character = $this->character($request);
        try {
            $this->saigne->payOffering($character);
            return response()->json(['message' => 'Or sacrifié. En attente du témoin.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Le témoin paie 200 or */
    public function saigneWitnessPayOffering(Request $request): JsonResponse
    {
        $character = $this->character($request);
        try {
            $this->saigne->payWitnessOffering($character);
            return response()->json(['message' => 'Or sacrifié. Rendez-vous à la crypte.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Tick de zone crypte : ajoute des secondes d'épreuve.
     * Appelé par le tick JS toutes les 30 secondes si le perso est en phase 3.
     */
    public function saigneZoneTick(Request $request): JsonResponse
    {
        $data      = $request->validate(['seconds' => 'required|integer|min:1|max:120']);
        $character = $this->character($request);

        if (!$this->saigne->isInCrypteZone($character)) {
            return response()->json(['in_zone' => false]);
        }

        try {
            $this->saigne->addZoneSeconds($character, $data['seconds']);
            $status = $this->saigne->statusForCharacter($character);
            return response()->json(['in_zone' => true, 'ritual' => $status['ritual']]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    // ─── OBSCURS-NÉ : RITUEL ───────────────────────────────────────────────────

    public function obscurInitiate(Request $request): JsonResponse
    {
        $data      = $request->validate(['carte_identite_id' => 'required|integer']);
        $initiator = $this->character($request);
        $carte     = CarteIdentite::findOrFail($data['carte_identite_id']);

        try {
            $ritual = $this->obscur->initiateRitual($initiator, $carte);
            return response()->json(['message' => 'Rituel initié.', 'ritual_id' => $ritual->id]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Le joueur abandonne son personnage mort (permet de créer un nouveau perso) */
    public function abandonDeadCharacter(Request $request): JsonResponse
    {
        $user      = $request->user();
        $dead      = app(DeathService::class)->getDeadCharacter($user->id);

        if (!$dead) {
            return response()->json(['error' => 'Aucun personnage mort à abandonner.'], 422);
        }

        app(DeathService::class)->abandonDeadCharacter($dead);
        return response()->json(['message' => 'Personnage abandonné. Vous pouvez créer un nouveau personnage.']);
    }

    public function obscurJoin(Request $request): JsonResponse
    {
        $data      = $request->validate(['ritual_id' => 'required|integer']);
        $character = $this->character($request);
        $ritual    = ObscurRitual::findOrFail($data['ritual_id']);

        try {
            $this->obscur->joinRitual($character, $ritual);
            return response()->json(['message' => 'Vous avez rejoint le rituel et payé votre sacrifice.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function obscurStartEpreuve(Request $request): JsonResponse
    {
        $data   = $request->validate(['ritual_id' => 'required|integer']);
        $ritual = ObscurRitual::findOrFail($data['ritual_id']);

        try {
            $this->obscur->startEpreuve($ritual);
            return response()->json(['message' => 'Épreuve lancée. Restez à l\'autel pendant 6 heures.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Tick de zone autel : accumule les secondes si tous les participants sont présents */
    public function obscurZoneTick(Request $request): JsonResponse
    {
        $data      = $request->validate(['ritual_id' => 'required|integer', 'seconds' => 'required|integer|min:1|max:120']);
        $character = $this->character($request);
        $ritual    = ObscurRitual::findOrFail($data['ritual_id']);

        if (!$this->obscur->allParticipantsAtAltar($ritual)) {
            return response()->json(['all_present' => false]);
        }

        try {
            $this->obscur->addZoneSeconds($ritual, $data['seconds']);
            return response()->json(['all_present' => true, 'status' => $this->obscur->statusForRitual($ritual->fresh())]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function obscurStatus(Request $request): JsonResponse
    {
        $data   = $request->validate(['ritual_id' => 'required|integer']);
        $ritual = ObscurRitual::findOrFail($data['ritual_id']);
        return response()->json($this->obscur->statusForRitual($ritual));
    }

    // ─── LYKHAN ────────────────────────────────────────────────────────────────

    public function lykhanStatus(Request $request): JsonResponse
    {
        return response()->json($this->lykhan->statusForCharacter($this->character($request)));
    }

    /** Choix du type après le 1er meurtre (gris / blanc / noir) */
    public function lykhanChooseType(Request $request): JsonResponse
    {
        $data = $request->validate(['type' => 'required|in:gris,blanc,noir']);
        try {
            $this->lykhan->chooseType($this->character($request), $data['type']);
            return response()->json(['message' => "Vous avez embrassé votre nature de Lykhan {$data['type']}."]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Déclenche la transformation manuellement */
    public function lykhanTransform(Request $request): JsonResponse
    {
        try {
            $this->lykhan->startTransformation($this->character($request));
            return response()->json(['message' => 'Transformation déclenchée.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Met fin à la transformation manuelle */
    public function lykhanRevert(Request $request): JsonResponse
    {
        try {
            $character = $this->character($request);
            $this->lykhan->endTransformation($character);
            $cost = $this->lykhan->getType($character) === 'blanc' ? LykhanService::BLANC_HP_COST_PCT : 0;
            return response()->json([
                'message' => 'Transformation terminée.' . ($cost ? " Coût : -{$cost}% PV max." : ''),
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    // ─── HELPER ────────────────────────────────────────────────────────────────

    private function character(Request $request): GameCharacter
    {
        return app(CharacterService::class)->firstOrCreateFor($request->user());
    }
}
