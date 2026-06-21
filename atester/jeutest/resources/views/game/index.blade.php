@extends('layout')

@section('title', 'Terres Lentes')

@section('body')
<div class="game-shell">
    <aside class="left-panel">
        <div class="brand-row">
            <div>
                <strong>Terres Lentes</strong>
                <span id="coords">0,0</span>
            </div>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Sortir</button></form>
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
    </aside>

    <section class="right-panel">
        <div class="status-grid">
            <div>
                <span>Sante</span>
                <strong id="health">100</strong>
                <div class="stat-mini-bar"><div class="stat-mini-bar-fill" id="healthBarFill" style="width:100%"></div></div>
            </div>
            <div>
                <span>Endurance</span>
                <strong id="endurance">100</strong>
                <div class="stat-mini-bar"><div class="stat-mini-bar-fill" id="enduranceBarFill" style="width:100%"></div></div>
            </div>
            <div><span>Faim</span><strong id="hunger">0</strong></div>
            <div><span>Poids</span><strong id="weight">0/60</strong></div>
            <div><span>Bourse</span><strong id="wallet">0cu</strong></div>
        </div>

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

        <div id="buildingPanel" class="building-panel d-none">
            <div class="building-panel-head">
                <div>
                    <strong id="buildingName">Batiment</strong>
                    <small id="buildingMeta"></small>
                </div>
                <button class="btn btn-sm btn-outline-light" onclick="closeBuildingPanel()">Fermer</button>
            </div>
            <div id="buildingActions" class="building-actions"></div>
            <div id="buildingStorage" class="building-storage"></div>
            <div id="marketPanel" class="d-none"></div>
            <div id="mintPanel" class="d-none"></div>
        </div>

        <div id="claimPanel" class="claim-panel d-none">
            <div class="building-panel-head">
                <div>
                    <strong id="claimName">Claim</strong>
                    <small id="claimMeta"></small>
                </div>
                <button class="btn btn-sm btn-outline-light" onclick="closeClaimPanel()">Fermer</button>
            </div>
            <div class="claim-capacity"><div id="claimCapacityBar"></div></div>
            <div id="claimBuildings" class="claim-building-grid"></div>
            <div id="claimChestSection"></div>
            <div id="claimParcelsSection"></div>
            <div id="claimBuildSection"></div>
        </div>

        <div id="raceStatusBar" class="race-status-bar"></div>

        <ul class="nav nav-tabs" id="gameTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#inventoryTab">Inventaire</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#skillsTab">Metiers</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#craftTab">Craft</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#buildTab">Build</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cityTab">Ville</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#propertiesTab" onclick="loadProperties()">Proprietes</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#guildTab" onclick="openGuildTab()">Guilde</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#statsTab" onclick="openStatsTab()">Stats</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#militaryTab" onclick="openMilitaryTab()">Militaire</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="inventoryTab">
                <div id="nearbyPlayersPanel"></div>
                <div class="px-2 pt-2">
                    <button class="btn btn-sm btn-outline-warning w-100" onclick="openTradeForm()">Proposer un echange</button>
                </div>
                <div id="inventory" class="list-panel"></div>
                <div id="groundLootPanel" class="px-2 pb-2"></div>
                <div id="heldCartesPanel" class="px-2 pb-2"></div>
            </div>
            <div class="tab-pane fade" id="skillsTab"><div id="skills" class="list-panel"></div></div>
            <div class="tab-pane fade" id="craftTab"><div id="crafts" class="list-panel"></div></div>
            <div class="tab-pane fade" id="buildTab"><div id="builds" class="build-panel"></div></div>
            <div class="tab-pane fade" id="cityTab"><div id="city" class="list-panel"></div></div>
            <div class="tab-pane fade" id="propertiesTab"><div id="properties" class="list-panel"></div></div>
            <div class="tab-pane fade" id="guildTab"><div id="guildPanel" class="list-panel"></div></div>
            <div class="tab-pane fade" id="statsTab"><div id="statsPanel" class="list-panel"></div></div>
            <div class="tab-pane fade" id="militaryTab"><div id="militaryPanel" class="list-panel"></div></div>
        </div>
        <div id="log" class="event-log"></div>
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
                {{-- Initiate form --}}
                <div id="tradeInitForm">
                    <p class="text-muted small">Proposez un echange a un joueur proche ou entrez son nom.</p>
                    <div id="tradeNearbyList" class="mb-2"></div>
                    <div class="input-group input-group-sm">
                        <input type="text" id="tradeReceiverName" class="form-control bg-secondary text-white border-secondary" placeholder="Nom du personnage...">
                        <button class="btn btn-warning" onclick="initiateTradeByName()">Proposer</button>
                    </div>
                </div>
                {{-- Active trade view --}}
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

{{-- Écran de mort (overlay, caché par défaut) --}}
<div id="deathScreen" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.85); z-index:9999; align-items:center; justify-content:center;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/game-current.js') }}?v={{ filemtime(public_path('js/game-current.js')) }}"></script>
@endsection
