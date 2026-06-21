@extends('layout')

@section('title', 'Terres Lentes')

@section('body')
<div class="game-shell">

    {{-- ═══ GAUCHE : Carte ═══ --}}
    <div class="map-area">
        <div class="map-header">
            <div>
                <strong>Terres Lentes</strong>
                <span id="coords" class="map-coords">0,0</span>
            </div>
            <form method="post" action="{{ route('logout') }}">@csrf
                <button class="btn btn-sm btn-outline-light">Sortir</button>
            </form>
        </div>

        <canvas id="worldMap" width="760" height="620"></canvas>

        <div class="map-footer">
            <div class="map-footer-main">
                <span id="tileInfo">Selectionnez une case.</span>
                <span id="moveInfo"></span>
            </div>
            <div id="movementPanel" class="movement-panel d-none">
                <div>
                    <strong id="movementDestination">Destination</strong>
                    <small id="movementStatus">Selectionnez une case sur la carte.</small>
                </div>
                <div class="movement-actions">
                    <button id="runButton" class="btn btn-sm btn-outline-light d-none" onclick="toggleRunMode()">Courir</button>
                    <button id="stopButton" class="btn btn-sm btn-danger d-none" onclick="stopMovement()">S'arrêter</button>
                    <button id="moveButton" class="btn btn-sm btn-warning" onclick="moveToSelected()">Deplacer</button>
                </div>
            </div>
            <div id="zonePanel" class="zone-panel d-none"></div>
        </div>

        <div id="log" class="map-log"></div>

        {{-- Overlay bâtiment --}}
        <div id="buildingOverlay" class="map-overlay d-none">
            <div class="building-panel-head">
                <div>
                    <strong id="buildingName">Batiment</strong>
                    <small id="buildingMeta"></small>
                </div>
                <button class="btn btn-sm btn-outline-light" onclick="closeBuildingPanel()">✕</button>
            </div>
            <div id="buildingActions" class="building-actions"></div>
            <div id="buildingStorage" class="building-storage"></div>
            <div id="marketPanel" class="d-none"></div>
            <div id="mintPanel" class="d-none"></div>
        </div>

        {{-- Overlay claim --}}
        <div id="claimOverlay" class="map-overlay map-overlay-claim d-none">
            <div class="building-panel-head">
                <div>
                    <strong id="claimName">Claim</strong>
                    <small id="claimMeta"></small>
                </div>
                <button class="btn btn-sm btn-outline-light" onclick="closeClaimPanel()">✕</button>
            </div>
            <div class="claim-capacity"><div id="claimCapacityBar"></div></div>
            <div id="claimBuildings" class="claim-building-grid"></div>
            <div id="claimChestSection"></div>
            <div id="claimParcelsSection"></div>
            <div id="claimBuildSection"></div>
        </div>
    </div>

    {{-- ═══ DROITE : Panneau personnage ═══ --}}
    <section class="right-panel">

        {{-- Bande de statuts compacte --}}
        <div class="status-strip">
            <div class="status-pill status-hp">
                <span>HP</span>
                <strong id="health">100</strong>
                <div class="stat-mini-bar"><div class="stat-mini-bar-fill" id="healthBarFill" style="width:100%"></div></div>
            </div>
            <div class="status-pill status-end">
                <span>End</span>
                <strong id="endurance">100</strong>
                <div class="stat-mini-bar"><div class="stat-mini-bar-fill" id="enduranceBarFill" style="width:100%"></div></div>
            </div>
            <div class="status-pill"><span>Faim</span><strong id="hunger">0</strong></div>
            <div class="status-pill"><span>Poids</span><strong id="weight">0/60</strong></div>
            <div class="status-pill status-wallet"><span>Bourse</span><strong id="wallet">0cu</strong></div>
        </div>

        {{-- Bannière morsure + minage + race --}}
        <div id="morsureBar" class="morsure-banner d-none">
            <span style="font-size:1.4rem">🩸</span>
            <div>
                <strong>Vous avez été mordu par un Lykhan</strong>
                <small id="morsureCountdown" class="d-block"></small>
            </div>
        </div>

        <div id="miningPanel" class="action-panel d-none">
            <div class="d-flex justify-content-between">
                <strong id="miningTarget">Minage</strong>
                <span id="miningTimer">60s</span>
            </div>
            <div class="progress mt-2" role="progressbar">
                <div id="miningProgress" class="progress-bar bg-warning" style="width: 0%"></div>
            </div>
            <small id="miningDetails"></small>
        </div>

        <div id="raceStatusBar" class="race-status-bar"></div>

        {{-- Navigation 5 onglets --}}
        <nav class="game-nav" id="gameTabs">
            <button class="nav-tab active" data-bs-toggle="tab" data-bs-target="#panel-sac">
                <span class="nav-tab-icon">🎒</span><span class="nav-tab-label">Sac</span>
            </button>
            <button class="nav-tab" data-bs-toggle="tab" data-bs-target="#panel-faire" onclick="renderActiveTab()">
                <span class="nav-tab-icon">⚒</span><span class="nav-tab-label">Faire</span>
            </button>
            <button class="nav-tab" data-bs-toggle="tab" data-bs-target="#panel-monde" onclick="renderCityTab(state.character)">
                <span class="nav-tab-icon">🏛</span><span class="nav-tab-label">Monde</span>
            </button>
            <button class="nav-tab" data-bs-toggle="tab" data-bs-target="#panel-combat" onclick="openMilitaryTab()">
                <span class="nav-tab-icon">⚔</span><span class="nav-tab-label">Combat</span>
            </button>
            <button class="nav-tab" data-bs-toggle="tab" data-bs-target="#panel-stats" onclick="openStatsTab()">
                <span class="nav-tab-icon">📊</span><span class="nav-tab-label">Stats</span>
            </button>
        </nav>

        <div class="tab-content right-tab-content">

            {{-- SAC --}}
            <div class="tab-pane fade show active" id="panel-sac">
                <div id="nearbyPlayersPanel"></div>
                <div class="px-2 pt-2">
                    <button class="btn btn-sm btn-outline-warning w-100" onclick="openTradeForm()">Proposer un echange</button>
                </div>
                <div id="inventory" class="list-panel"></div>
                <div id="groundLootPanel" class="px-2 pb-2"></div>
                <div id="heldCartesPanel" class="px-2 pb-2"></div>
            </div>

            {{-- FAIRE : Métiers / Craft / Build --}}
            <div class="tab-pane fade" id="panel-faire">
                <div class="sub-tabs">
                    <button class="sub-tab active" data-sub="metiers" onclick="showFaireSub('metiers')">Métiers</button>
                    <button class="sub-tab" data-sub="craft" onclick="showFaireSub('craft')">Craft</button>
                    <button class="sub-tab" data-sub="build" onclick="showFaireSub('build')">Build</button>
                </div>
                <div id="faire-metiers"><div id="skills" class="list-panel"></div></div>
                <div id="faire-craft" class="d-none"><div id="crafts" class="list-panel"></div></div>
                <div id="faire-build" class="d-none"><div id="builds" class="build-panel"></div></div>
            </div>

            {{-- MONDE : Ville / Propriétés / Guilde --}}
            <div class="tab-pane fade" id="panel-monde">
                <div class="sub-tabs">
                    <button class="sub-tab active" data-sub="ville" onclick="showMondeSub('ville'); renderCityTab(state.character)">Ville</button>
                    <button class="sub-tab" data-sub="props" onclick="loadProperties()">Propriétés</button>
                    <button class="sub-tab" data-sub="guilde" onclick="openGuildTab()">Guilde</button>
                </div>
                <div id="monde-ville"><div id="city" class="list-panel"></div></div>
                <div id="monde-props" class="d-none"><div id="properties" class="list-panel"></div></div>
                <div id="monde-guilde" class="d-none"><div id="guildPanel" class="list-panel"></div></div>
            </div>

            {{-- COMBAT : Militaire --}}
            <div class="tab-pane fade" id="panel-combat">
                <div id="militaryPanel" class="list-panel"></div>
            </div>

            {{-- STATS --}}
            <div class="tab-pane fade" id="panel-stats">
                <div id="statsPanel" class="list-panel"></div>
            </div>

        </div>
    </section>
</div>

{{-- Race Selection Modal --}}
<div class="modal fade" id="raceModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">Choisissez votre race</h5>
            </div>
            <div class="modal-body" id="raceModalBody">
                <p class="text-muted small mb-3">Ce choix est permanent. Chaque race a des statistiques de départ et des traits raciaux uniques.</p>
                <div id="raceCards" class="d-flex gap-3 flex-wrap"></div>
            </div>
        </div>
    </div>
</div>

{{-- Trade Modal --}}
<div class="modal fade" id="tradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="tradeModalTitle">Echange</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="tradeModalBody">
                <div id="tradeInitForm">
                    <p class="text-muted small">Proposez un echange a un joueur proche ou entrez son nom.</p>
                    <div id="tradeNearbyList" class="mb-2"></div>
                    <div class="input-group input-group-sm">
                        <input type="text" id="tradeReceiverName" class="form-control bg-secondary text-white border-secondary" placeholder="Nom du personnage...">
                        <button class="btn btn-warning" onclick="initiateTradeByName()">Proposer</button>
                    </div>
                </div>
                <div id="tradeActiveView" class="d-none">
                    <div id="tradeSidesContainer" class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="border border-secondary rounded p-2">
                                <strong id="tradeMyLabel">Votre cote</strong>
                                <div id="tradeMySlotsDiv" class="mt-1 mb-2 small"></div>
                                <div id="tradeAddMyItemForm">
                                    <select id="tradeItemSelect" class="form-select form-select-sm bg-secondary text-white border-secondary mb-1"></select>
                                    <div class="input-group input-group-sm mb-1">
                                        <input type="number" id="tradeItemQty" class="form-control bg-secondary text-white border-secondary" placeholder="Quantite" min="1" value="1">
                                        <button class="btn btn-outline-warning btn-sm" onclick="submitAddTradeItem()">+ Item</button>
                                    </div>
                                    <select id="tradeParcelleSelect" class="form-select form-select-sm bg-secondary text-white border-secondary mb-1" style="display:none"></select>
                                    <button id="tradeAddParcelleBtn" class="btn btn-outline-secondary btn-sm w-100" onclick="toggleParcelleSelect()" style="display:none">+ Parcelle</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border border-secondary rounded p-2">
                                <strong id="tradeTheirLabel">Leur cote</strong>
                                <div id="tradeTheirSlotsDiv" class="mt-1 small"></div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span id="tradeStatusBadge" class="badge bg-secondary">En attente</span>
                        <button class="btn btn-sm btn-success" onclick="confirmTrade()">Confirmer</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="cancelTrade()">Annuler</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Écran de mort --}}
<div id="deathScreen" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.85); z-index:9999; align-items:center; justify-content:center;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/game-current.js') }}?v={{ filemtime(public_path('js/game-current.js')) }}"></script>
@endsection
