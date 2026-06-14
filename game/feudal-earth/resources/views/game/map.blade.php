<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 mb-0">Feudal Earth — Carte</h2>
                <div class="text-muted small">
                    @if($character)
                        Métier: <strong>{{ $character->profession->name }}</strong>
                        — XP: {{ $character->xp }}
                        — Niveau: {{ $character->level }}
                    @else
                        <span class="text-danger">Aucun personnage.</span>
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <button id="gpsBtn" class="btn btn-sm btn-success">📍 Me localiser</button>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('game.inventory') }}">Inventaire</a>
            </div>
        </div>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid px-3">

            {{-- Barre de statut GPS --}}
            <div id="gpsStatus" class="alert alert-warning py-2 mb-2 small">
                GPS non actif — clique sur "Me localiser" pour activer.
            </div>

            {{-- Carte --}}
            <div id="map" style="height: 55vh; border-radius: 12px; overflow: hidden;"></div>

            {{-- Panneau d'infos node sélectionnée --}}
            <div id="nodePanel" class="card mt-3 d-none">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span id="nodePanelTitle" class="fw-bold">Node</span>
                    <span id="nodeDistanceBadge" class="badge bg-secondary"></span>
                </div>
                <div class="card-body">

                    {{-- Action: poser un bâtiment --}}
                    <div id="buildSection">
                        <button id="buildBtn" class="btn btn-primary btn-sm" disabled>
                            🏗 Poser un bâtiment
                        </button>
                        <span id="buildHint" class="text-muted small ms-2"></span>
                    </div>

                    <hr class="my-2" />

                    {{-- Mes bâtiments sur cette node --}}
                    <div class="fw-bold small mb-1">Mes bâtiments sur cette node</div>
                    <div id="myBuildingsList" class="mb-2">
                        <span class="text-muted small">Aucun bâtiment.</span>
                    </div>

                    {{-- Bâtiments des autres joueurs --}}
                    <div class="fw-bold small mb-1 text-muted">Autres bâtiments</div>
                    <div id="otherBuildingsList">
                        <span class="text-muted small">Aucun.</span>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <script>
    // -------------------------------------------------------------------------
    // Données initiales
    // -------------------------------------------------------------------------
    const nodes     = @json($nodes);
    const csrfToken = '{{ csrf_token() }}';

    // -------------------------------------------------------------------------
    // Carte Leaflet
    // -------------------------------------------------------------------------
    const map = L.map('map').setView([43.66, 7.15], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

    // Couleurs par type de node
    const typeColor = { FOREST: '#2d7a2d', MINE: '#888', HUNT: '#c07020', FIELD: '#c8b400' };
    const typeIcon  = { FOREST: '🌲', MINE: '⛏', HUNT: '🏹', FIELD: '🌾' };

    let playerLat = null, playerLng = null;
    let playerMarker = null;
    let selectedNode = null;

    // Cercle de présence joueur
    let playerCircle = null;

    // -------------------------------------------------------------------------
    // Markers nodes
    // -------------------------------------------------------------------------
    const nodeMarkers = {};

    nodes.forEach(n => {
        const color = typeColor[n.type] || '#333';
        const icon  = typeIcon[n.type]  || '?';

        const divIcon = L.divIcon({
            html: `<div style="background:${color};color:#fff;border-radius:50%;width:36px;height:36px;
                              display:flex;align-items:center;justify-content:center;font-size:18px;
                              box-shadow:0 2px 6px rgba(0,0,0,.4)">${icon}</div>`,
            iconSize: [36, 36], iconAnchor: [18, 18], className: ''
        });

        const marker = L.marker([n.lat, n.lng], { icon: divIcon }).addTo(map);

        // Cercle de rayon
        L.circle([n.lat, n.lng], {
            radius: n.radius_m || 50,
            color, fillColor: color, fillOpacity: 0.08, weight: 1
        }).addTo(map);

        marker.on('click', () => selectNode(n));
        nodeMarkers[n.id] = marker;
    });

    // -------------------------------------------------------------------------
    // GPS
    // -------------------------------------------------------------------------
    document.getElementById('gpsBtn').addEventListener('click', () => {
        if (!navigator.geolocation) {
            setGpsStatus('⚠️ Géolocalisation non supportée par ce navigateur.', 'danger');
            return;
        }
        setGpsStatus('🔄 Localisation en cours…', 'info');

        navigator.geolocation.watchPosition(
            onGpsSuccess,
            onGpsError,
            { enableHighAccuracy: true, maximumAge: 5000, timeout: 15000 }
        );
    });

    function onGpsSuccess(pos) {
        playerLat = pos.coords.latitude;
        playerLng = pos.coords.longitude;
        const acc  = Math.round(pos.coords.accuracy);

        setGpsStatus(`📍 Position: ${playerLat.toFixed(6)}, ${playerLng.toFixed(6)} (±${acc}m)`, 'success');

        // Marker joueur
        if (!playerMarker) {
            playerMarker = L.circleMarker([playerLat, playerLng], {
                radius: 8, color: '#0d6efd', fillColor: '#0d6efd', fillOpacity: 0.9
            }).addTo(map);
            map.setView([playerLat, playerLng], 15);
        } else {
            playerMarker.setLatLng([playerLat, playerLng]);
        }

        // Rafraîchir le panneau si une node est sélectionnée
        if (selectedNode) refreshNodePanel(selectedNode);
    }

    function onGpsError(err) {
        setGpsStatus(`⚠️ Erreur GPS: ${err.message}`, 'danger');
    }

    function setGpsStatus(msg, type = 'warning') {
        const el = document.getElementById('gpsStatus');
        el.className = `alert alert-${type} py-2 mb-2 small`;
        el.textContent = msg;
    }

    // -------------------------------------------------------------------------
    // Sélection d'une node
    // -------------------------------------------------------------------------
    function selectNode(node) {
        selectedNode = node;
        document.getElementById('nodePanel').classList.remove('d-none');
        document.getElementById('nodePanelTitle').textContent =
            `${typeIcon[node.type] || ''} ${node.type} — ${node.key}`;

        refreshNodePanel(node);
    }

    async function refreshNodePanel(node) {
        // Distance
        let inRange = false;
        if (playerLat !== null) {
            const dist = haversine(playerLat, playerLng, node.lat, node.lng);
            const distLabel = dist < 1000 ? `${Math.round(dist)}m` : `${(dist/1000).toFixed(1)}km`;
            const radius = node.radius_m || 50;
            inRange = dist <= radius;
            document.getElementById('nodeDistanceBadge').textContent = distLabel;
            document.getElementById('nodeDistanceBadge').className =
                `badge ${inRange ? 'bg-success' : 'bg-danger'}`;
        } else {
            document.getElementById('nodeDistanceBadge').textContent = 'GPS requis';
            document.getElementById('nodeDistanceBadge').className = 'badge bg-secondary';
        }

        // Bouton construire
        const buildBtn  = document.getElementById('buildBtn');
        const buildHint = document.getElementById('buildHint');
        buildBtn.disabled = !inRange || playerLat === null;
        buildHint.textContent = inRange
            ? 'Tu es dans la zone !'
            : (playerLat === null ? 'Active le GPS d\'abord.' : 'Approche-toi de la node.');

        buildBtn.onclick = inRange ? () => placeBuilding(node) : null;

        // Charger les bâtiments
        try {
            const resp = await fetch(`/game/nodes/${node.id}/buildings`, {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            });
            const data = await resp.json();
            renderBuildings(data.buildings || [], inRange);
        } catch(e) {
            document.getElementById('myBuildingsList').innerHTML =
                `<span class="text-danger small">Erreur de chargement.</span>`;
        }
    }

    function renderBuildings(buildings, inRange) {
        const mine  = buildings.filter(b => b.is_mine);
        const other = buildings.filter(b => !b.is_mine);

        // Mes bâtiments
        const myEl = document.getElementById('myBuildingsList');
        if (mine.length === 0) {
            myEl.innerHTML = '<span class="text-muted small">Aucun bâtiment.</span>';
        } else {
            myEl.innerHTML = mine.map(b => {
                const stored = b.stored_amount ?? 0;
                const cap    = b.storage_cap ?? 1;
                const pct    = Math.min(100, Math.round(stored / cap * 100));
                const ready  = stored > 0;
                return `
                <div class="border rounded p-2 mb-1 small">
                    <div class="d-flex justify-content-between">
                        <span>🏠 <strong>${b.name}</strong> niv.${b.level}</span>
                        <span class="text-muted">${b.production_rate}/h</span>
                    </div>
                    <div class="progress my-1" style="height:6px">
                        <div class="progress-bar ${ready ? 'bg-success' : 'bg-secondary'}"
                             style="width:${pct}%"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>${stored} / ${cap} ${b.resource_key ?? ''}</span>
                        <button class="btn btn-xs btn-outline-success btn-sm py-0 px-2"
                                ${(!ready || !inRange) ? 'disabled' : ''}
                                onclick="collectBuilding(${b.id})">
                            Récolter
                        </button>
                    </div>
                </div>`;
            }).join('');
        }

        // Autres bâtiments
        const otherEl = document.getElementById('otherBuildingsList');
        if (other.length === 0) {
            otherEl.innerHTML = '<span class="text-muted small">Aucun.</span>';
        } else {
            otherEl.innerHTML = other.map(b =>
                `<span class="badge bg-light text-dark border me-1 mb-1">
                    ${b.name} — ${b.owner_name}
                </span>`
            ).join('');
        }
    }

    // -------------------------------------------------------------------------
    // Actions
    // -------------------------------------------------------------------------
    async function placeBuilding(node) {
        const btn = document.getElementById('buildBtn');
        btn.disabled = true;
        btn.textContent = '⏳ Construction…';

        try {
            const resp = await fetch(`/game/nodes/${node.id}/buildings`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ lat: playerLat, lng: playerLng })
            });
            const data = await resp.json();
            showToast(data.message, data.ok ? 'success' : 'danger');
            if (data.ok) refreshNodePanel(node);
        } catch(e) {
            showToast('Erreur réseau.', 'danger');
        } finally {
            btn.textContent = '🏗 Poser un bâtiment';
            btn.disabled = false;
        }
    }

    async function collectBuilding(buildingId) {
        try {
            const resp = await fetch(`/game/buildings/${buildingId}/collect`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ lat: playerLat, lng: playerLng })
            });
            const data = await resp.json();
            showToast(data.message, data.ok ? 'success' : 'warning');
            if (data.ok && selectedNode) refreshNodePanel(selectedNode);
        } catch(e) {
            showToast('Erreur réseau.', 'danger');
        }
    }

    // -------------------------------------------------------------------------
    // Utilitaires
    // -------------------------------------------------------------------------

    /** Formule Haversine côté JS (mètres) */
    function haversine(lat1, lng1, lat2, lng2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2)**2
                + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) * Math.sin(dLng/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    /** Toast Bootstrap simple */
    function showToast(msg, type = 'success') {
        const container = document.getElementById('toastContainer');
        const id = 'toast_' + Date.now();
        container.insertAdjacentHTML('beforeend', `
            <div id="${id}" class="toast align-items-center text-bg-${type} border-0 show mb-2" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${msg}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            onclick="document.getElementById('${id}').remove()"></button>
                </div>
            </div>`);
        setTimeout(() => document.getElementById(id)?.remove(), 4000);
    }
    </script>

    {{-- Conteneur toasts --}}
    <div id="toastContainer"
         style="position:fixed;bottom:1rem;right:1rem;z-index:9999;min-width:280px"></div>

</x-app-layout>
