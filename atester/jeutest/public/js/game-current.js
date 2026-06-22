const state = {
    tiles: new Map(),
    character: null,
    movement: null,
    miningAction: null,
    gatheringAction: null,
    currentTerrain: null,
    lastMiningResult: null,
    lastGatheringResult: null,
    selected: null,
    hoverTile: null,
    buildPlan: null,
    selectedBuilding: null,
    selectedClaim: null,
    claimPlan: false,
    recipes: [],
    buildings: [],
    claims: [],
    nearbyBuildings: [],
    regions: [],
    professionTree: [],
    professionSelection: { locked: false, selected: [], max: 3 },
    professionDraft: new Set(),
    tileSize: 9.6,
    zoom: 0.22,
    mapChunks: {
        ready: false,
        chunks: [],
        cache: new Map(),
        collisionCache: new Map(),
        loading: new Set(),
        collisionLoading: new Set(),
        maxGridX: 0,
        maxGridY: 0,
        chunkWidth: 200,
        chunkHeight: 100,
        pixelWidth: 1920,
        pixelHeight: 920,
        pixelsPerKmX: 9.6,
        pixelsPerKmY: 9.2,
        hasVisualMap: false,
    },
    isPanning: false,
    panStart: null,
    cameraOffset: { x: 0, y: 0 },
    activeTrade: null,
    nearbyZones: [],
    nearbyMiningZones: [],
    lastMiningMessage: null,
    walletCopper: 0,
    nearbyCharacters: [],
    groundLoot: [],
    hoveredPlayer: null,
    ownedProperties: [],
    lastInventory: [],
    guild: null,
    military: { army: null, group: null },
    nearbyMilitaryGroups: [],
    stats: null,
    computedStats: null,
    race: null,
    needsSetup: false,
    saigneStatus: null,
    isDead: false,
    diedAt: null,
    heldCartes: [],
    lykhan: null,
};

const KM_PER_CHUNK_X = 200;
const KM_PER_CHUNK_Y = 100;
const CHUNK_PIXEL_WIDTH = 1920;
const CHUNK_PIXEL_HEIGHT = 920;
const CHUNK_MANIFEST_URL = '/assets/maps/map_chunks.json';
const CHUNK_BASE_URL = '/assets/maps/chunks/';
const COLLISION_BASE_URL = '/assets/maps/collisions/';
const CHUNK_PRELOAD_MARGIN = 1;

const canvas = document.getElementById('worldMap');
const ctx = canvas.getContext('2d');
const csrf = document.querySelector('meta[name="csrf-token"]').content;

const colors = {
    forest: '#2f6b3f',
    plain: '#7e8b4e',
    hill: '#777248',
    coast: '#8b875c',
    mountain: '#6f6b63',
    steep_mountain: '#4f4d49',
    river: '#367fa2',
    deep_river: '#235d84',
    lake: '#245f89',
    sea: '#1f5679',
    ocean: '#173f62',
    swamp: '#536b52',
};

const buildingIcons = {
    campfire: 'F',
    chest: 'C',
    tent: 'T',
    sawmill: 'S',
    forge: 'G',
    quarry: 'Q',
    farm: 'A',
    house: 'H',
    town_hall: 'M',
    market: 'R',
    barracks: 'B',
    wall: 'W',
    guard_tower: 'O',
    warehouse: 'E',
};

const buildingSizes = {
    campfire: { width: 1, height: 1 },
    chest: { width: 1, height: 1 },
    tent: { width: 2, height: 2 },
    sawmill: { width: 3, height: 3 },
    forge: { width: 3, height: 3 },
    quarry: { width: 4, height: 4 },
    farm: { width: 4, height: 4 },
    house: { width: 2, height: 2 },
    town_hall: { width: 5, height: 5 },
    market: { width: 4, height: 4 },
    barracks: { width: 4, height: 4 },
    wall: { width: 1, height: 1 },
    guard_tower: { width: 2, height: 2 },
    warehouse: { width: 4, height: 4 },
};

const professionTree = [
    {
        key: 'Recolte',
        name: 'Recolte',
        sigil: 'R',
        professions: [
            { key: 'lumberjack', name: 'Bucheron', sigil: 'BU', branches: ['Coupe bois', 'Bois rare', 'Exploitant forestier'], unlocks: [{ level: 1, label: 'Branches' }, { level: 5, label: 'Bois dense' }, { level: 15, label: 'Bois rare' }], specializations: ['Coupe rapide', 'Bois rares', 'Rendement foret'] },
            { key: 'miner', name: 'Mineur', sigil: 'MI', branches: ['Pierre', 'Cuivre', 'Fer', 'Argent', 'Or'], unlocks: [{ level: 0, label: 'Pierre' }, { level: 0, label: 'Argile' }, { level: 5, label: 'Cuivre' }, { level: 10, label: 'Charbon' }, { level: 15, label: 'Fer pauvre' }, { level: 25, label: 'Fer avance' }, { level: 40, label: 'Argent' }, { level: 55, label: 'Or' }, { level: 70, label: 'Gemmes' }], specializations: ['Extraction', 'Minerais rares', 'Rendement', 'Qualite'] },
            { key: 'hunter', name: 'Chasseur', sigil: 'CH', branches: ['Pistage', 'Cuir', 'Viande'], unlocks: [{ level: 1, label: 'Viande' }, { level: 8, label: 'Cuir propre' }, { level: 20, label: 'Os rares' }], specializations: ['Pistage', 'Depouillage', 'Pieges'] },
            { key: 'fisher', name: 'Pecheur', sigil: 'PE', branches: ['Eau', 'Poisson', 'Rivieres'], unlocks: [{ level: 1, label: 'Eau' }, { level: 6, label: 'Peche riviere' }, { level: 18, label: 'Filets' }], specializations: ['Filets', 'Rivieres', 'Endurance'] },
        ],
    },
    {
        key: 'Agriculture',
        name: 'Agriculture',
        sigil: 'A',
        professions: [
            { key: 'farmer', name: 'Fermier', sigil: 'FE', branches: ['Ble', 'Legumes', 'Lin'], unlocks: [{ level: 1, label: 'Ble' }, { level: 6, label: 'Legumes' }, { level: 12, label: 'Lin' }], specializations: ['Rendement champs', 'Semences', 'Qualite recolte'] },
            { key: 'breeder', name: 'Eleveur', sigil: 'EL', branches: ['Laine', 'Betail', 'Soins'], unlocks: [{ level: 1, label: 'Laine' }, { level: 10, label: 'Betail' }, { level: 25, label: 'Traits robustes' }], specializations: ['Croissance', 'Soins', 'Lignees'] },
        ],
    },
    {
        key: 'Artisanat',
        name: 'Artisanat',
        sigil: 'AR',
        professions: [
            { key: 'blacksmith', name: 'Forgeron', sigil: 'FO', branches: ['Lingots', 'Outils', 'Armes'], unlocks: [{ level: 1, label: 'Lingots simples' }, { level: 8, label: 'Outils fer' }, { level: 20, label: 'Armes' }], specializations: ['Outils', 'Armes', 'Qualite metal'] },
            { key: 'carpenter', name: 'Charpentier', sigil: 'CA', branches: ['Planches', 'Manches', 'Structures'], unlocks: [{ level: 1, label: 'Planches' }, { level: 4, label: 'Manches' }, { level: 14, label: 'Assemblages' }], specializations: ['Assemblage', 'Outils bois', 'Structures'] },
            { key: 'stonemason', name: 'Tailleur de pierre', sigil: 'TP', branches: ['Pierre taillee', 'Briques', 'Fondations'], unlocks: [{ level: 1, label: 'Pierre taillee' }, { level: 6, label: 'Briques' }, { level: 18, label: 'Fondations' }], specializations: ['Taille fine', 'Briques', 'Monuments'] },
            { key: 'tanner', name: 'Tanneur', sigil: 'TA', branches: ['Cuir', 'Renforts', 'Armures'], unlocks: [{ level: 1, label: 'Cuir' }, { level: 12, label: 'Renforts' }, { level: 28, label: 'Armures souples' }], specializations: ['Cuir fin', 'Renforts', 'Durabilite'] },
            { key: 'weaver', name: 'Tisserand', sigil: 'TI', branches: ['Corde', 'Tissu', 'Toiles'], unlocks: [{ level: 1, label: 'Corde' }, { level: 7, label: 'Tissu' }, { level: 18, label: 'Toiles solides' }], specializations: ['Cordage', 'Tissus', 'Teinture'] },
            { key: 'alchemist', name: 'Alchimiste', sigil: 'AL', branches: ['Herbes', 'Remedes', 'Catalyseurs'], unlocks: [{ level: 1, label: 'Herbes' }, { level: 15, label: 'Remedes' }, { level: 35, label: 'Catalyseurs' }], specializations: ['Remedes', 'Extraction', 'Catalyse'] },
        ],
    },
    {
        key: 'Construction',
        name: 'Construction',
        sigil: 'C',
        professions: [
            { key: 'builder', name: 'Constructeur', sigil: 'CO', branches: ['Survie', 'Production', 'Defense'], unlocks: [{ level: 1, label: 'Campement' }, { level: 8, label: 'Ateliers' }, { level: 18, label: 'Defense' }], specializations: ['Chantiers', 'Entretien', 'Defense'] },
            { key: 'architect', name: 'Architecte', sigil: 'AC', prerequisite: 'Constructeur niveau 10', branches: ['Mairie', 'Ville', 'Cite'], unlocks: [{ level: 3, label: 'Mairie' }, { level: 15, label: 'Urbanisme' }, { level: 35, label: 'Cite' }], specializations: ['Urbanisme', 'Territoire', 'Bonus ville'] },
        ],
    },
    {
        key: 'Combat',
        name: 'Combat',
        sigil: 'CB',
        professions: [
            { key: 'soldier', name: 'Soldat', sigil: 'SO', branches: ['Epee', 'Bouclier', 'Armure'], unlocks: [{ level: 1, label: 'Posture' }, { level: 10, label: 'Bouclier' }, { level: 25, label: 'Armure' }], specializations: ['Endurance', 'Blocage', 'Discipline'] },
            { key: 'archer', name: 'Archer', sigil: 'AR', branches: ['Arc', 'Portee', 'Precision'], unlocks: [{ level: 1, label: 'Arc simple' }, { level: 12, label: 'Portee' }, { level: 30, label: 'Tir precis' }], specializations: ['Precision', 'Portee', 'Cadence'] },
            { key: 'cavalier', name: 'Cavalier', sigil: 'CV', prerequisite: 'Monture', branches: ['Monture', 'Charge', 'Mobilite'], unlocks: [{ level: 1, label: 'Equitation' }, { level: 18, label: 'Charge' }, { level: 40, label: 'Mobilite' }], specializations: ['Charge', 'Vitesse', 'Lance'] },
        ],
    },
    {
        key: 'Social',
        name: 'Social',
        sigil: 'S',
        professions: [
            { key: 'merchant', name: 'Marchand', sigil: 'MA', branches: ['Prix', 'Marche', 'Caravanes'], unlocks: [{ level: 1, label: 'Echange' }, { level: 10, label: 'Taxes' }, { level: 30, label: 'Caravanes' }], specializations: ['Prix', 'Routes', 'Stockage'] },
            { key: 'governor', name: 'Gouverneur', sigil: 'GO', prerequisite: 'Ville', branches: ['Roles', 'Taxes', 'Alliances'], unlocks: [{ level: 1, label: 'Roles' }, { level: 15, label: 'Taxes' }, { level: 35, label: 'Alliances' }], specializations: ['Permissions', 'Diplomatie', 'Administration'] },
        ],
    },
];

async function api(path, options = {}) {
    const response = await fetch(`/api/game/${path}`, {
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        ...options,
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.message || 'Action impossible');
    return data;
}

function log(message) {
    const node = document.createElement('div');
    node.textContent = `[${new Date().toLocaleTimeString()}] ${message}`;
    document.getElementById('log').prepend(node);
}

function formatDuration(totalSeconds) {
    const seconds = Math.max(0, Math.ceil(totalSeconds));
    if (seconds >= 3600) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);

        return minutes ? `${hours}h ${minutes}min` : `${hours}h`;
    }

    if (seconds >= 60) {
        const minutes = Math.floor(seconds / 60);
        const rest = seconds % 60;

        return rest ? `${minutes}min ${rest}s` : `${minutes}min`;
    }

    return `${seconds}s`;
}

async function refreshAll() {
    await loadChunkManifest();
    const data = await api('state');
    state.character = data.character;
    state.movement = data.movement;
    state.miningAction = data.mining_action;
    state.gatheringAction = data.gathering_action;
    state.currentTerrain = data.current_terrain;
    state.nearbyBuildings = data.nearby_buildings || [];
    state.recipes = data.recipes;
    state.buildings = data.buildings;
    state.professionTree = data.profession_tree || professionTree;
    state.professionSelection = data.profession_selection || { locked: false, selected: [], max: 3 };
    state.nearbyZones        = data.nearby_zones         || [];
    state.nearbyMiningZones  = data.nearby_mining_zones  || [];
    state.walletCopper = data.wallet_copper || 0;
    state.nearbyCharacters = data.nearby_characters || [];
    state.groundLoot       = data.ground_loot || [];
    state.isDead           = data.is_dead || false;
    state.diedAt           = data.died_at || null;
    state.heldCartes       = data.held_cartes || [];
    state.lykhan           = data.lykhan || null;
    state.morsure          = data.lykhan?.morsure || null;

    // Choix de type Lykhan en attente après premier kill
    if (state.lykhan?.pending_choice) openLykhanChoiceModal();
    state.guild              = data.guild || null;
    state.military           = data.military || { army: null, group: null };
    state.nearbyMilitaryGroups = data.military?.nearby_groups || [];
    state.stats         = data.stats || null;
    state.computedStats = data.computed_stats || null;
    state.race          = data.race || null;
    state.needsSetup    = data.needs_setup || false;
    state.skills        = data.skills || [];

    if (state.needsSetup) {
        openRaceModal();
    }

    // Charger le statut Saigné si le perso a une race (rituel en cours ou actif)
    if (state.race) {
        try {
            state.saigneStatus = await api('special/saigne/status');
        } catch (_) {
            state.saigneStatus = null;
        }
    }

    if (data.mining_message) {
        if (data.mining_message !== state.lastMiningMessage) {
            state.lastMiningMessage = data.mining_message;
            log(`[Minage] ${data.mining_message}`);
            showMiningNotif(data.mining_message);
        }
    }
    if (data.mining_result && !data.mining_message) {
        const r = data.mining_result;
        const sig = `${r.item}:${r.quantity}:${r.quantite_restante}`;
        if (sig !== state.lastMiningResult) {
            state.lastMiningResult = sig;
            if (r.item) log(`Extraction terminée : ${r.item} x${r.quantity}${r.exhausted ? ' — Gisement épuisé !' : ''}`);
        }
    }
    if (data.gathering_result) {
        const signature = `${data.gathering_result.resource_type}:${data.gathering_result.quantity}`;
        if (signature !== state.lastGatheringResult) {
            state.lastGatheringResult = signature;
            log(`Recolte terminee: ${data.gathering_result.item} x${data.gathering_result.quantity}`);
        }
    }
    renderPanels(data);
    await loadMap();
}

async function loadChunkManifest() {
    if (state.mapChunks.ready) return;

    state.mapChunks.ready = true;

    try {
        const response = await fetch(`${CHUNK_MANIFEST_URL}?v=${Date.now()}`, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) return;

        const chunks = await response.json();
        if (!Array.isArray(chunks) || chunks.length === 0) return;

        state.mapChunks.chunks = chunks;
        state.mapChunks.hasVisualMap = true;
        state.mapChunks.maxGridX = Math.max(...chunks.map(chunk => chunk.grid_x));
        state.mapChunks.maxGridY = Math.max(...chunks.map(chunk => chunk.grid_y));
        state.mapChunks.chunkWidth = chunks[0].world_width || KM_PER_CHUNK_X;
        state.mapChunks.chunkHeight = chunks[0].world_height || KM_PER_CHUNK_Y;
        state.mapChunks.pixelWidth = chunks[0].pixel_width || chunks[0].width || CHUNK_PIXEL_WIDTH;
        state.mapChunks.pixelHeight = chunks[0].pixel_height || chunks[0].height || CHUNK_PIXEL_HEIGHT;
        state.mapChunks.pixelsPerKmX = state.mapChunks.pixelWidth / state.mapChunks.chunkWidth;
        state.mapChunks.pixelsPerKmY = state.mapChunks.pixelHeight / state.mapChunks.chunkHeight;
    } catch (error) {
        state.mapChunks.hasVisualMap = false;
    }
}

async function loadMap() {
    const data = await api('map?radius=13');
    state.tiles.clear();
    data.tiles.forEach(tile => state.tiles.set(`${tile.x}:${tile.y}`, tile));
    if (data.buildings) state.buildings = data.buildings;
    state.claims = data.claims || [];
    state.regions = data.regions || [];
    if (!state.selectedBuilding) {
        renderCurrentResourceInfo();
    }
    draw();
}

function characterPosition() {
    if (!state.character) return { x: 0, y: 0 };
    const movement = state.movement;
    if (!movement) return { x: Number(state.character.precise_x ?? state.character.x), y: Number(state.character.precise_y ?? state.character.y) };
    const start = new Date(movement.started_at).getTime();
    const end = new Date(movement.arrives_at).getTime();
    const t = Math.min(1, Math.max(0, (Date.now() - start) / Math.max(1, end - start)));

    return positionAlongPath(movement, t);
}

function positionAlongPath(movement, ratio) {
    const path = Array.isArray(movement.path) && movement.path.length >= 2
        ? movement.path
        : [{ x: movement.from_x, y: movement.from_y }, { x: movement.to_x, y: movement.to_y }];
    const segments = [];
    let total = 0;

    for (let i = 1; i < path.length; i++) {
        const from = { x: Number(path[i - 1].x), y: Number(path[i - 1].y) };
        const to = { x: Number(path[i].x), y: Number(path[i].y) };
        const distance = Math.hypot(to.x - from.x, to.y - from.y);
        segments.push({ from, to, distance });
        total += distance;
    }

    if (!total) return { x: Number(movement.to_x), y: Number(movement.to_y) };

    const target = total * ratio;
    let covered = 0;
    for (const segment of segments) {
        if (covered + segment.distance >= target) {
            const local = segment.distance ? (target - covered) / segment.distance : 0;

            return {
                x: segment.from.x + ((segment.to.x - segment.from.x) * local),
                y: segment.from.y + ((segment.to.y - segment.from.y) * local),
            };
        }
        covered += segment.distance;
    }

    return { x: Number(movement.to_x), y: Number(movement.to_y) };
}

function draw() {
    if (!state.character) return;
    const pos = characterPosition();
    const size = state.mapChunks.pixelsPerKmX * state.zoom;
    const sizeY = size * mapUnitRatioY();
    canvas.width = canvas.clientWidth;
    canvas.height = canvas.clientHeight;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    const cols = Math.ceil(canvas.width / size);
    const rows = Math.ceil(canvas.height / sizeY);
    clampCameraOffset(pos, cols, rows);
    const originX = pos.x - cols / 2 - state.cameraOffset.x;
    const originY = pos.y - rows / 2 - state.cameraOffset.y;

    const drewChunks = drawChunkLayer(originX, originY, size, sizeY, cols, rows);
    if (!drewChunks) {
        drawMapBackground(originX, originY, size);
        drawRegions(originX, originY, size);
        drawNaturalDetails(originX, originY, size);
        drawRoutesAndRivers(originX, originY, size);
    }
    drawMovementPath(originX, originY, size);
    drawClaims(originX, originY, size);

    // Les batiments sont geres dans les claims et ne sont plus affiches directement sur la map.

    if (state.buildPlan && state.hoverTile) {
        drawBuildPreview(originX, originY, size);
    }

    if (state.claimPlan && state.hoverTile) {
        drawClaimPreview(originX, originY, size);
    }

    if (state.selected) {
        ctx.strokeStyle = '#f1d16b';
        ctx.lineWidth = 3;
        const selected = worldToScreen(state.selected.x, state.selected.y, originX, originY, size);
        ctx.beginPath();
        ctx.arc(selected.x, selected.y, 12 * state.zoom, 0, Math.PI * 2);
        ctx.stroke();
        ctx.lineWidth = 1;
    }

    drawNearbyPlayers(originX, originY, size);

    // Draw enemy military group markers (⚔ diamond shape at leader position)
    (state.nearbyMilitaryGroups || []).forEach(g => {
        if (!g.px && !g.py) return;
        const gp = worldToScreen(g.px, g.py, originX, originY, size);
        const r = Math.max(5, 7 * state.zoom);
        ctx.save();
        ctx.fillStyle = 'rgba(200,60,60,0.85)';
        ctx.strokeStyle = '#ff9090';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(gp.x, gp.y - r);
        ctx.lineTo(gp.x + r, gp.y);
        ctx.lineTo(gp.x, gp.y + r);
        ctx.lineTo(gp.x - r, gp.y);
        ctx.closePath();
        ctx.fill();
        ctx.stroke();
        ctx.fillStyle = '#ffffff';
        ctx.font = `bold ${Math.max(9, 11 * state.zoom)}px sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('⚔', gp.x, gp.y);
        ctx.restore();
    });

    const player = worldToScreen(pos.x, pos.y, originX, originY, size);
    ctx.save();
    ctx.fillStyle = '#3b82f6';
    ctx.strokeStyle = '#bfdbfe';
    ctx.lineWidth = Math.max(2, 3 * state.zoom);
    ctx.beginPath();
    ctx.arc(player.x, player.y, Math.max(6, 9 * state.zoom), 0, Math.PI * 2);
    ctx.fill();
    ctx.stroke();
    ctx.restore();
    document.getElementById('coords').textContent = `${pos.x.toFixed(2)},${pos.y.toFixed(2)}`;

    if (state.movement) {
        const remaining = Math.max(0, Math.ceil((new Date(state.movement.arrives_at).getTime() - Date.now()) / 1000));
        document.getElementById('moveInfo').textContent = remaining ? `Trajet: ${formatDuration(remaining)}` : 'Arrivee en cours';
        if (!remaining) refreshMovement();
    } else {
        document.getElementById('moveInfo').textContent = '';
    }

    if (!state.selectedBuilding) {
        renderCurrentResourceInfo();
    }
    renderMovementPanel();

    renderMiningProgress();
}

function worldToScreen(x, y, originX, originY, size) {
    return { x: (x - originX) * size, y: (y - originY) * size * mapUnitRatioY() };
}

function tileIsBlocked(x, y, tile = null) {
    return tile?.walkable === false || isWorldCollisionBlocked(x + 0.5, y + 0.5);
}

function isWorldCollisionBlocked(x, y) {
    if (!state.mapChunks.hasVisualMap) return false;

    const chunk = chunkForWorld(x, y);
    if (!chunk) return false;

    const key = `${chunk.grid_x}:${chunk.grid_y}`;
    const entry = state.mapChunks.collisionCache.get(key);
    if (!entry) {
        requestCollisionImage(chunk, key);
        return false;
    }

    entry.lastSeen = performance.now();
    if (!entry.loaded || entry.missing) return false;

    const chunkWidth = chunk.world_width || state.mapChunks.chunkWidth;
    const chunkHeight = chunk.world_height || state.mapChunks.chunkHeight;
    const localX = x - chunk.x;
    const localY = y - chunk.y;
    const pixelX = Math.max(0, Math.min(entry.width - 1, Math.floor((localX / chunkWidth) * entry.width)));
    const pixelY = Math.max(0, Math.min(entry.height - 1, Math.floor((localY / chunkHeight) * entry.height)));

    try {
        const [r, g, b] = entry.context.getImageData(pixelX, pixelY, 1, 1).data;
        return r === 0 && g === 0 && b === 0;
    } catch (error) {
        return false;
    }
}

function chunkForWorld(x, y) {
    return state.mapChunks.chunks.find(chunk => {
        const chunkWidth = chunk.world_width || state.mapChunks.chunkWidth;
        const chunkHeight = chunk.world_height || state.mapChunks.chunkHeight;

        return x >= chunk.x && x < chunk.x + chunkWidth && y >= chunk.y && y < chunk.y + chunkHeight;
    });
}

function mapUnitRatioY() {
    if (!state.mapChunks.hasVisualMap) return 1;

    return state.mapChunks.pixelsPerKmY / Math.max(0.001, state.mapChunks.pixelsPerKmX);
}

function clampCameraOffset(pos, cols, rows) {
    if (!state.mapChunks.hasVisualMap) return;

    const maxX = (state.mapChunks.maxGridX + 1) * state.mapChunks.chunkWidth;
    const maxY = (state.mapChunks.maxGridY + 1) * state.mapChunks.chunkHeight;
    const minOffsetX = pos.x - cols / 2;
    const maxOffsetX = pos.x + cols / 2 - maxX;
    const minOffsetY = pos.y - rows / 2;
    const maxOffsetY = pos.y + rows / 2 - maxY;

    state.cameraOffset.x = Math.min(minOffsetX, Math.max(maxOffsetX, state.cameraOffset.x));
    state.cameraOffset.y = Math.min(minOffsetY, Math.max(maxOffsetY, state.cameraOffset.y));
}

function drawChunkLayer(originX, originY, size, sizeY, cols, rows) {
    if (!state.mapChunks.hasVisualMap) return false;

    ctx.fillStyle = '#171913';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    const visibleKeys = new Set();
    const marginX = state.mapChunks.chunkWidth * CHUNK_PRELOAD_MARGIN;
    const marginY = state.mapChunks.chunkHeight * CHUNK_PRELOAD_MARGIN;
    const minX = originX - marginX;
    const maxX = originX + cols + marginX;
    const minY = originY - marginY;
    const maxY = originY + rows + marginY;

    state.mapChunks.chunks.forEach(chunk => {
        const chunkWidth = chunk.world_width || state.mapChunks.chunkWidth;
        const chunkHeight = chunk.world_height || state.mapChunks.chunkHeight;
        if (chunk.x + chunkWidth < minX || chunk.x > maxX || chunk.y + chunkHeight < minY || chunk.y > maxY) return;

        const key = `${chunk.grid_x}:${chunk.grid_y}`;
        visibleKeys.add(key);
        const screen = worldToScreen(chunk.x, chunk.y, originX, originY, size);
        const entry = state.mapChunks.cache.get(key);
        requestCollisionImage(chunk, key);

        if (entry?.loaded) {
            entry.lastSeen = performance.now();
            ctx.drawImage(entry.image, Math.round(screen.x), Math.round(screen.y), Math.ceil(chunkWidth * size) + 1, Math.ceil(chunkHeight * sizeY) + 1);
            return;
        }

        requestChunkImage(chunk, key);
        ctx.fillStyle = '#22251b';
        ctx.fillRect(Math.round(screen.x), Math.round(screen.y), Math.ceil(chunkWidth * size) + 1, Math.ceil(chunkHeight * sizeY) + 1);
    });

    unloadFarChunks(visibleKeys);

    return true;
}

function requestChunkImage(chunk, key) {
    if (state.mapChunks.cache.has(key) || state.mapChunks.loading.has(key)) return;

    state.mapChunks.loading.add(key);
    const image = new Image();
    image.decoding = 'async';
    image.onload = () => {
        state.mapChunks.cache.set(key, { image, loaded: true, lastSeen: performance.now() });
        state.mapChunks.loading.delete(key);
        draw();
    };
    image.onerror = () => {
        state.mapChunks.loading.delete(key);
    };
    image.src = `${CHUNK_BASE_URL}${chunk.file}`;
}

function requestCollisionImage(chunk, key) {
    if (state.mapChunks.collisionCache.has(key) || state.mapChunks.collisionLoading.has(key)) return;

    state.mapChunks.collisionLoading.add(key);
    const image = new Image();
    image.decoding = 'async';
    image.onload = () => {
        const canvas = document.createElement('canvas');
        canvas.width = image.naturalWidth || image.width;
        canvas.height = image.naturalHeight || image.height;
        const context = canvas.getContext('2d', { willReadFrequently: true });
        context.drawImage(image, 0, 0);
        if (collisionImageLooksEmpty(context, canvas.width, canvas.height)) {
            state.mapChunks.collisionCache.set(key, { loaded: false, missing: true, lastSeen: performance.now() });
            state.mapChunks.collisionLoading.delete(key);
            draw();
            return;
        }
        state.mapChunks.collisionCache.set(key, {
            image,
            canvas,
            context,
            width: canvas.width,
            height: canvas.height,
            loaded: true,
            lastSeen: performance.now(),
        });
        state.mapChunks.collisionLoading.delete(key);
        draw();
    };
    image.onerror = () => {
        state.mapChunks.collisionCache.set(key, { loaded: false, missing: true, lastSeen: performance.now() });
        state.mapChunks.collisionLoading.delete(key);
    };
    image.src = `${COLLISION_BASE_URL}${chunk.file}`;
}

function collisionImageLooksEmpty(context, width, height) {
    const stepX = Math.max(1, Math.floor(width / 24));
    const stepY = Math.max(1, Math.floor(height / 16));

    for (let y = 0; y < height; y += stepY) {
        for (let x = 0; x < width; x += stepX) {
            const [r, g, b] = context.getImageData(x, y, 1, 1).data;
            if (r !== 0 || g !== 0 || b !== 0) {
                return false;
            }
        }
    }

    return true;
}

function unloadFarChunks(visibleKeys) {
    state.mapChunks.cache.forEach((entry, key) => {
        if (visibleKeys.has(key)) return;
        if (performance.now() - entry.lastSeen < 1500) return;
        state.mapChunks.cache.delete(key);
    });
    state.mapChunks.collisionCache.forEach((entry, key) => {
        if (visibleKeys.has(key)) return;
        if (performance.now() - entry.lastSeen < 1500) return;
        state.mapChunks.collisionCache.delete(key);
    });
}

function drawMapBackground(originX, originY, size) {
    const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
    gradient.addColorStop(0, '#2b2b1d');
    gradient.addColorStop(1, '#181a13');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = 'rgba(224, 203, 145, .035)';
    for (let i = 0; i < 90; i++) {
        const x = (i * 97) % canvas.width;
        const y = (i * 53) % canvas.height;
        ctx.beginPath();
        ctx.arc(x, y, 1 + (i % 3), 0, Math.PI * 2);
        ctx.fill();
    }
}

function drawRegions(originX, originY, size) {
    state.regions.forEach(region => {
        if (!region.polygon?.length) return;
        ctx.beginPath();
        region.polygon.forEach((point, index) => {
            const screen = worldToScreen(point.x, point.y, originX, originY, size);
            index ? ctx.lineTo(screen.x, screen.y) : ctx.moveTo(screen.x, screen.y);
        });
        ctx.closePath();
        ctx.fillStyle = regionColor(region.biome, .78);
        ctx.fill();
        ctx.strokeStyle = 'rgba(238, 220, 163, .22)';
        ctx.lineWidth = 1;
        ctx.stroke();

        const label = centroid(region.polygon);
        const screen = worldToScreen(label.x, label.y, originX, originY, size);
        if (screen.x > -80 && screen.x < canvas.width + 80 && screen.y > -40 && screen.y < canvas.height + 40) {
            ctx.fillStyle = 'rgba(245, 234, 210, .62)';
            ctx.font = `${Math.max(10, 11 * state.zoom)}px system-ui`;
            ctx.textAlign = 'center';
            ctx.fillText(region.name.split(' ').slice(0, 3).join(' '), screen.x, screen.y);
        }
    });
}

function drawNaturalDetails(originX, originY, size) {
    state.tiles.forEach(tile => {
        const center = worldToScreen(tile.x + .5, tile.y + .5, originX, originY, size);
        if (center.x < -size || center.x > canvas.width + size || center.y < -size || center.y > canvas.height + size) return;
        const seed = Math.abs(hashCode(`${tile.x}:${tile.y}:${tile.terrain}`));
        ctx.save();
        if (tile.terrain === 'forest') {
            ctx.fillStyle = 'rgba(31, 74, 38, .6)';
            for (let i = 0; i < 3; i++) {
                ctx.beginPath();
                ctx.arc(center.x + ((seed + i * 17) % 22 - 11) * state.zoom, center.y + ((seed + i * 29) % 22 - 11) * state.zoom, 4 * state.zoom, 0, Math.PI * 2);
                ctx.fill();
            }
        }
        if (['mountain', 'steep_mountain'].includes(tile.terrain)) {
            ctx.strokeStyle = 'rgba(230, 220, 190, .35)';
            ctx.beginPath();
            ctx.moveTo(center.x - 10 * state.zoom, center.y + 9 * state.zoom);
            ctx.lineTo(center.x, center.y - 10 * state.zoom);
            ctx.lineTo(center.x + 10 * state.zoom, center.y + 9 * state.zoom);
            ctx.stroke();
        }
        if (['lake', 'sea', 'ocean'].includes(tile.terrain)) {
            ctx.fillStyle = 'rgba(54, 127, 162, .75)';
            ctx.beginPath();
            ctx.ellipse(center.x, center.y, 17 * state.zoom, 11 * state.zoom, (seed % 30) / 10, 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.restore();
    });
}

function drawRoutesAndRivers(originX, originY, size) {
    const roads = [];
    const rivers = [];
    state.tiles.forEach(tile => {
        if (tile.road) roads.push(tile);
        if (['river', 'deep_river'].includes(tile.terrain)) rivers.push(tile);
    });
    drawTilePath(rivers, originX, originY, size, 'rgba(58, 138, 176, .85)', 9 * state.zoom);
    drawTilePath(roads, originX, originY, size, 'rgba(188, 158, 96, .72)', 4 * state.zoom);
}

function drawCollisionOverlay(originX, originY, size) {
    const sizeY = size * mapUnitRatioY();
    state.tiles.forEach(tile => {
        if (!tileIsBlocked(Number(tile.x), Number(tile.y), tile)) return;
        const point = worldToScreen(Number(tile.x), Number(tile.y), originX, originY, size);
        if (point.x < -size || point.x > canvas.width + size || point.y < -sizeY || point.y > canvas.height + sizeY) return;
        ctx.fillStyle = ['lake', 'river', 'deep_river', 'sea', 'ocean'].includes(tile.terrain)
            ? 'rgba(19, 58, 82, .30)'
            : 'rgba(26, 24, 22, .34)';
        ctx.fillRect(point.x, point.y, size + 1, sizeY + 1);
    });
}

function drawTilePath(tiles, originX, originY, size, color, width) {
    if (!tiles.length) return;
    ctx.save();
    ctx.strokeStyle = color;
    ctx.lineWidth = width;
    ctx.lineCap = 'round';
    tiles.sort((a, b) => a.x === b.x ? a.y - b.y : a.x - b.x);
    ctx.beginPath();
    tiles.forEach((tile, index) => {
        const point = worldToScreen(tile.x + .5, tile.y + .5, originX, originY, size);
        index ? ctx.lineTo(point.x, point.y) : ctx.moveTo(point.x, point.y);
    });
    ctx.stroke();
    ctx.restore();
}

function drawMovementPath(originX, originY, size) {
    if (!state.movement) return;
    const current = characterPosition();
    const route = Array.isArray(state.movement.path) && state.movement.path.length
        ? [{ x: current.x, y: current.y }, ...state.movement.path.slice(1)]
        : [{ x: current.x, y: current.y }, { x: Number(state.movement.to_x), y: Number(state.movement.to_y) }];
    const end = worldToScreen(Number(state.movement.to_x), Number(state.movement.to_y), originX, originY, size);
    ctx.save();
    ctx.strokeStyle = 'rgba(225, 29, 72, .92)';
    ctx.lineWidth = 2;
    ctx.setLineDash([8, 6]);
    ctx.beginPath();
    route.forEach((point, index) => {
        const screen = worldToScreen(Number(point.x), Number(point.y), originX, originY, size);
        index ? ctx.lineTo(screen.x, screen.y) : ctx.moveTo(screen.x, screen.y);
    });
    ctx.stroke();
    ctx.setLineDash([]);
    ctx.fillStyle = '#e11d48';
    ctx.beginPath();
    ctx.arc(end.x, end.y, 4 * state.zoom, 0, Math.PI * 2);
    ctx.fill();
    ctx.restore();
}

function regionColor(biome, alpha = 1) {
    const hex = colors[biome] || '#77704c';
    const rgb = hex.match(/\w\w/g).map(v => parseInt(v, 16));
    return `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${alpha})`;
}

function resourceColor(type) {
    return {
        wood: '#284f2f', branches: '#4e6533', plant_fibers: '#8a9a59', herbs: '#7ea35c',
        stone: '#aaa08b', clay: '#9c6b4d', sand: '#c8b77a', copper: '#b56f3a',
        iron: '#7f817d', coal: '#303030', silver: '#c9ced0', gold: '#d6b34c',
    }[type] || '#d9c37b';
}

function centroid(points) {
    const sum = points.reduce((acc, point) => ({ x: acc.x + Number(point.x), y: acc.y + Number(point.y) }), { x: 0, y: 0 });

    return { x: sum.x / points.length, y: sum.y / points.length };
}

function hashCode(value) {
    return String(value).split('').reduce((hash, char) => ((hash << 5) - hash) + char.charCodeAt(0), 0);
}

function drawBuildingIcon(building, sx, sy, size) {
    const owned = building.owned;
    const width = Math.max(1, Number(building.width_tiles || 1));
    const height = Math.max(1, Number(building.height_tiles || 1));
    const drawWidth = size * width;
    const drawHeight = size * mapUnitRatioY() * height;
    ctx.save();
    ctx.fillStyle = building.key === 'town_hall' ? '#d8b85c' : building.key === 'chest' ? '#9a6b35' : '#7e6040';
    ctx.strokeStyle = owned ? '#7ad17a' : '#2a2118';
    ctx.lineWidth = owned ? 3 : 2;
    ctx.beginPath();
    ctx.roundRect(sx + 4, sy + 4, drawWidth - 8, drawHeight - 8, 4);
    ctx.fill();
    ctx.stroke();
    ctx.fillStyle = '#18140e';
    ctx.font = '700 12px system-ui';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(buildingIcons[building.key] || 'B', sx + drawWidth / 2, sy + drawHeight / 2);
    if (state.selectedBuilding?.id === building.id) {
        ctx.strokeStyle = '#f1d16b';
        ctx.lineWidth = 2;
        ctx.strokeRect(sx + 2, sy + 2, drawWidth - 4, drawHeight - 4);
    }
    ctx.restore();
}

function drawClaims(originX, originY, size) {
    const sizeY = size * mapUnitRatioY();
    state.claims.forEach(claim => {
        const point = worldToScreen(Number(claim.x), Number(claim.y), originX, originY, size);
        const width = Number(claim.width_tiles || 5) * size;
        const height = Number(claim.height_tiles || 5) * sizeY;
        ctx.save();
        ctx.fillStyle = claim.owned ? 'rgba(216, 184, 92, .16)' : 'rgba(180, 180, 180, .1)';
        ctx.strokeStyle = claim.owned ? '#d8b85c' : '#9b9482';
        ctx.lineWidth = 3;
        ctx.fillRect(point.x, point.y, width, height);
        ctx.strokeRect(point.x, point.y, width, height);
        ctx.fillStyle = '#fff7d6';
        ctx.font = '700 12px system-ui';
        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.fillText(`${claim.owner} - Claim N${claim.level}`, point.x + 6, point.y + 6);
        ctx.restore();
    });
}

function drawBuildPreview(originX, originY, size) {
    const sx = Math.round((state.hoverTile.x - originX) * size);
    const sy = Math.round((state.hoverTile.y - originY) * size);
    const footprint = buildFootprint(state.buildPlan?.result, state.hoverTile.x, state.hoverTile.y);
    const valid = canPlaceAt(state.hoverTile.x, state.hoverTile.y).ok;
    const sizeY = size * mapUnitRatioY();
    ctx.save();
    ctx.globalAlpha = .68;
    ctx.fillStyle = valid ? '#7ad17a' : '#c95757';
    ctx.fillRect(sx + 3, sy + 3, (size * footprint.width) - 6, (sizeY * footprint.height) - 6);
    ctx.globalAlpha = 1;
    ctx.strokeStyle = valid ? '#b8f2a0' : '#ff9d9d';
    ctx.lineWidth = 2;
    ctx.strokeRect(sx + 2, sy + 2, (size * footprint.width) - 4, (sizeY * footprint.height) - 4);
    ctx.strokeStyle = valid ? 'rgba(21, 23, 19, .28)' : 'rgba(255, 255, 255, .28)';
    ctx.lineWidth = 1;
    for (let dx = 1; dx < footprint.width; dx++) {
        ctx.beginPath();
        ctx.moveTo(sx + dx * size, sy + 2);
        ctx.lineTo(sx + dx * size, sy + sizeY * footprint.height - 2);
        ctx.stroke();
    }
    for (let dy = 1; dy < footprint.height; dy++) {
        ctx.beginPath();
        ctx.moveTo(sx + 2, sy + dy * sizeY);
        ctx.lineTo(sx + size * footprint.width - 2, sy + dy * sizeY);
        ctx.stroke();
    }
    ctx.fillStyle = '#151713';
    ctx.font = '700 12px system-ui';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(buildingIcons[state.buildPlan.result] || 'B', sx + (size * footprint.width) / 2, sy + (sizeY * footprint.height) / 2);
    ctx.restore();
}

function drawClaimPreview(originX, originY, size) {
    const sx = Math.round((state.hoverTile.x - originX) * size);
    const sy = Math.round((state.hoverTile.y - originY) * size * mapUnitRatioY());
    const sizeY = size * mapUnitRatioY();
    let valid = playerInsideClaimPreview(state.hoverTile.x, state.hoverTile.y, 5);
    for (let dx = 0; dx < 5; dx++) {
        for (let dy = 0; dy < 5; dy++) {
            const tileX = state.hoverTile.x + dx;
            const tileY = state.hoverTile.y + dy;
            const tile = state.tiles.get(`${tileX}:${tileY}`);
            if (!tile || tileIsBlocked(tileX, tileY, tile)) valid = false;
        }
    }
    ctx.save();
    ctx.globalAlpha = .55;
    ctx.fillStyle = valid ? '#7ad17a' : '#c95757';
    ctx.fillRect(sx, sy, size * 5, sizeY * 5);
    ctx.globalAlpha = 1;
    ctx.strokeStyle = valid ? '#b8f2a0' : '#ff9d9d';
    ctx.lineWidth = 3;
    ctx.strokeRect(sx, sy, size * 5, sizeY * 5);
    ctx.restore();
}

function playerInsideClaimPreview(x, y, size) {
    const pos = characterPosition();

    return pos.x >= x && pos.x < x + size && pos.y >= y && pos.y < y + size;
}

function formatCopper(copper) {
    copper = Math.max(0, Math.floor(copper));
    const or     = Math.floor(copper / 10000);
    copper -= or * 10000;
    const argent = Math.floor(copper / 100);
    copper -= argent * 100;
    const parts = [];
    if (or)     parts.push(`${or}or`);
    if (argent) parts.push(`${argent}ag`);
    if (copper) parts.push(`${copper}cu`);
    return parts.length ? parts.join(' ') : '0cu';
}

function renderPanels(data, skipActiveTab = false) {
    const c = data.character;
    document.getElementById('health').textContent = c.health;
    document.getElementById('endurance').textContent = c.endurance;
    document.getElementById('hunger').textContent = c.hunger;
    const weightEl = document.getElementById('weight');
    weightEl.textContent = `${c.carry_weight}/${c.carry_capacity}`;
    const over = c.carry_weight - c.carry_capacity;
    weightEl.style.color = over > 5 ? '#ff3030' : over > 0 ? '#ffaa30' : '';
    document.getElementById('wallet').textContent = formatCopper(state.walletCopper);

    // Mini HP / endurance bars
    const maxHp  = state.computedStats?.max_health || 100;
    const hpPct  = Math.min(100, Math.max(0, (c.health / maxHp) * 100));
    const endPct = Math.min(100, Math.max(0, c.endurance));
    const hbf = document.getElementById('healthBarFill');
    const ebf = document.getElementById('enduranceBarFill');
    if (hbf) hbf.style.width = hpPct + '%';
    if (ebf) ebf.style.width = endPct + '%';

    renderZoneFeedback(state.nearbyZones, state.skills);
    renderNearbyMiningZones(state.nearbyMiningZones || []);
    renderMorsureBar();
    renderRaceStatusBar();
    renderNearbyPlayers();

    state.lastInventory = data.inventory || [];
    renderList('inventory', data.inventory, row => `
        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;width:100%">
            <div>
                <strong>${row.item} ×${row.quantity}</strong>
                <br><small>${row.type}${row.durability !== null ? ` · dur.${row.durability}` : ''} · ${row.weight}kg/u</small>
            </div>
            <div style="display:flex;gap:3px;align-items:center;flex-shrink:0">
                <input type="number" min="1" max="${row.quantity}" value="1"
                       id="drop_qty_${row.id}"
                       onclick="event.stopPropagation()"
                       style="width:42px;background:#1a1a1a;color:#ccc;border:1px solid #333;border-radius:3px;padding:1px 4px;font-size:.72rem;text-align:center">
                <button onclick="dropItem(${row.id},${row.quantity})"
                        style="padding:1px 6px;font-size:.75rem;background:#2a1510;border:1px solid #5a2010;color:#c87060;border-radius:3px;cursor:pointer"
                        title="Jeter">🗑</button>
            </div>
        </div>
    `);

    renderGroundLootPanel();
    renderHeldCartesPanel();
    if (state.isDead) { renderDeathScreen(); return; }
    if (!skipActiveTab) renderActiveTab();
}

// Refresh silencieux pour les timers automatiques (fin de trajet, mining, gathering)
// Met à jour état + carte + barres, sans reconstruire l'onglet actif
async function refreshMovement() {
    await loadChunkManifest();
    const data = await api('state');
    state.character = data.character;
    state.movement = data.movement;
    state.miningAction = data.mining_action;
    state.gatheringAction = data.gathering_action;
    state.currentTerrain = data.current_terrain;
    state.nearbyBuildings = data.nearby_buildings || [];
    state.recipes = data.recipes;
    state.buildings = data.buildings;
    state.professionTree = data.profession_tree || professionTree;
    state.professionSelection = data.profession_selection || { locked: false, selected: [], max: 1 };
    state.nearbyZones        = data.nearby_zones         || [];
    state.nearbyMiningZones  = data.nearby_mining_zones  || [];
    state.walletCopper = data.wallet_copper || 0;
    state.nearbyCharacters = data.nearby_characters || [];
    state.groundLoot       = data.ground_loot || [];
    state.isDead           = data.is_dead || false;
    state.diedAt           = data.died_at || null;
    state.heldCartes       = data.held_cartes || [];
    state.lykhan           = data.lykhan || null;
    state.morsure          = data.lykhan?.morsure || null;
    state.guild              = data.guild || null;
    state.military           = data.military || { army: null, group: null };
    state.nearbyMilitaryGroups = data.military?.nearby_groups || [];
    state.stats         = data.stats || null;
    state.computedStats = data.computed_stats || null;
    state.race          = data.race || null;
    state.needsSetup    = data.needs_setup || false;
    state.skills        = data.skills || [];
    if (data.mining_message) {
        if (data.mining_message !== state.lastMiningMessage) {
            state.lastMiningMessage = data.mining_message;
            log(`[Minage] ${data.mining_message}`);
            showMiningNotif(data.mining_message);
        }
    }
    if (data.mining_result && !data.mining_message) {
        const r = data.mining_result;
        const sig = `${r.item}:${r.quantity}:${r.quantite_restante}`;
        if (sig !== state.lastMiningResult) {
            state.lastMiningResult = sig;
            if (r.item) log(`Extraction terminée : ${r.item} x${r.quantity}${r.exhausted ? ' — Gisement épuisé !' : ''}`);
        }
    }
    if (data.gathering_result) {
        const signature = `${data.gathering_result.resource_type}:${data.gathering_result.quantity}`;
        if (signature !== state.lastGatheringResult) {
            state.lastGatheringResult = signature;
            log(`Recolte terminee: ${data.gathering_result.item} x${data.gathering_result.quantity}`);
        }
    }
    renderPanels(data, true);
    await loadMap();
}

function activateMainTab(panelId) {
    const trigger = document.querySelector(`[data-bs-target="#${panelId}"]`);
    if (trigger) bootstrap.Tab.getOrCreateInstance(trigger).show();
}

function showFaireSub(sub) {
    ['metiers', 'craft', 'build'].forEach(s => {
        document.getElementById('faire-' + s)?.classList.toggle('d-none', s !== sub);
    });
    document.querySelectorAll('#panel-faire .sub-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.sub === sub);
    });
    renderActiveTab();
}

function showMondeSub(sub) {
    ['ville', 'props', 'guilde'].forEach(s => {
        document.getElementById('monde-' + s)?.classList.toggle('d-none', s !== sub);
    });
    document.querySelectorAll('#panel-monde .sub-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.sub === sub);
    });
}

function isTabActive(paneId) {
    const faireActive = document.getElementById('panel-faire')?.classList.contains('active');
    const mondeActive = document.getElementById('panel-monde')?.classList.contains('active');
    switch (paneId) {
        case 'skillsTab': return faireActive && !document.getElementById('faire-metiers')?.classList.contains('d-none');
        case 'craftTab':  return faireActive && !document.getElementById('faire-craft')?.classList.contains('d-none');
        case 'buildTab':  return faireActive && !document.getElementById('faire-build')?.classList.contains('d-none');
        case 'cityTab':   return mondeActive  && !document.getElementById('monde-ville')?.classList.contains('d-none');
        default:          return document.getElementById(paneId)?.classList.contains('active');
    }
}

function renderActiveTab() {
    const faireActive = document.getElementById('panel-faire')?.classList.contains('active');
    const mondeActive = document.getElementById('panel-monde')?.classList.contains('active');

    if (faireActive) {
        if (!document.getElementById('faire-metiers')?.classList.contains('d-none')) {
            renderProfessionTree(state.skills, state.recipes, state.professionTree);
        }
        if (!document.getElementById('faire-craft')?.classList.contains('d-none')) {
            const selectedKeys = new Set(state.professionSelection.selected || []);
            const craftRecipes = state.recipes.filter(r => r.type === 'craft' && (!r.profession_key || selectedKeys.has(r.profession_key)));
            renderCraftPanel(craftRecipes);
        }
        if (!document.getElementById('faire-build')?.classList.contains('d-none')) {
            renderBuildMenu(state.recipes.filter(r => r.type === 'building'));
        }
    }
    if (mondeActive && !document.getElementById('monde-ville')?.classList.contains('d-none')) {
        renderCityTab(state.character);
    }
}

// ─── VILLE TAB ───────────────────────────────────────────────────────────────

function renderCityTab(c) {
    const el = document.getElementById('city');
    if (!el) return;

    let html = '<div class="p-2 d-grid gap-2">';

    if (c.city) {
        html += `<div class="guild-header">
            <strong>${c.city.name}</strong>
            <span class="rank-badge">${c.city.level}</span>
            <div class="guild-meta">Taxes : ${c.city.tax_rate}%</div>
        </div>`;
    } else {
        html += `<div class="guild-header" style="border-color:#4a3c20">
            <strong style="color:var(--muted)">Aucune ville</strong>
            <div class="guild-meta">Construisez une mairie pour fonder un camp.</div>
        </div>`;
    }

    if (state.nearbyBuildings.length) {
        html += `<div class="craft-section-title">Bâtiments proches</div>`;
        html += state.nearbyBuildings.map(b => `
            <div style="display:flex;align-items:center;gap:8px;padding:6px 0;border-bottom:1px solid #252820;font-size:.82rem">
                <span class="build-icon" style="width:28px;height:28px;font-size:.7rem">${buildingIcons[b.key] || 'B'}</span>
                <div>
                    <strong>${b.name}</strong>
                    <small class="d-block text-muted">${b.distance_m}m</small>
                </div>
            </div>`).join('');
    } else {
        html += `<div style="font-size:.8rem;color:var(--muted)">Aucun bâtiment dans un rayon de 500m.</div>`;
    }

    html += '</div>';
    el.innerHTML = html;
}

// ─── BARRE MORSURE ────────────────────────────────────────────────────────────

function renderMorsureBar() {
    const el = document.getElementById('morsureBar');
    if (!el) return;

    const m = state.lykhan?.morsure;
    if (!m) {
        el.classList.add('d-none');
        return;
    }

    const resolvesAt = new Date(m.resolves_at);
    const left = Math.max(0, resolvesAt - Date.now());
    const h = Math.floor(left / 3_600_000);
    const min = Math.floor((left % 3_600_000) / 60_000);

    el.classList.remove('d-none');
    document.getElementById('morsureCountdown').textContent =
        `Résolution dans ${h}h ${min}m — mordu par ${m.bitten_by} — 80% mort / 20% éveil Lykhan`;
}

// ─── BARRE RACE PERSISTANTE ───────────────────────────────────────────────────

function renderRaceStatusBar() {
    const el = document.getElementById('raceStatusBar');
    if (!el) return;

    const r = state.race;
    const l = state.lykhan;

    if (!r) {
        el.innerHTML = '<span class="text-muted" style="font-size:.75rem">Aucune race</span>';
        return;
    }

    let parts = [];

    // Race de base
    const raceColor = { saigne: '#8b1a1a', obscur_ne: '#4a2080', lykhan: '#8b6914' }[r.key] ?? '#3b402f';
    parts.push(`<span class="race-badge" style="border-color:${raceColor};color:${raceColor === '#3b402f' ? 'var(--muted)' : '#ddd'};background:${raceColor}22">${r.name}</span>`);

    // Saigné : kill du jour
    if (r.key === 'saigne') {
        const killed = state.saigneStatus?.killed_today;
        const pvLoss = state.saigneStatus?.pv_loss_pct ?? 0;
        parts.push(killed
            ? `<span class="race-badge" style="border-color:#6a1010;color:#d86060;background:#1a080855">Soif apaisée</span>`
            : `<span class="race-badge" style="border-color:#dc3545;color:#ff6b6b;background:#2a050555">Soif active</span>`);
        if (pvLoss > 0) {
            parts.push(`<small style="color:#9e4444">−${pvLoss}% PV max</small>`);
        }
    }

    // Lykhan
    if (l?.has_gene) {
        const night = l.is_night;
        const nightIcon = night ? '🌙' : '☀️';
        const typeLabels = { gris: 'Gris', blanc: 'Blanc', noir: 'Noir' };
        const typeColors = { gris: '#6c757d', blanc: '#ced4da', noir: '#212529' };
        const textColors = { gris: '#ccc', blanc: '#111', noir: '#aaa' };

        if (l.is_lykhan && l.type) {
            const col = typeColors[l.type] ?? '#6c757d';
            const txt = textColors[l.type] ?? '#ccc';
            const transformed = l.is_transformed;
            parts.push(`<span class="race-badge ${transformed ? 'transformed' : ''}" style="border-color:${col};background:${col}22;color:${col}">${typeLabels[l.type] ?? l.type}${transformed ? ' ◆' : ''}</span>`);
            if (transformed && l.bonus) {
                parts.push(`<small style="color:#c8a24a">+${l.bonus.melee}% mélée &middot; +${l.bonus.hp}% PV</small>`);
            }
        } else if (l.pending_choice) {
            parts.push(`<span class="race-badge" style="border-color:#c8a24a;color:#c8a24a;background:#2a200855">Éveil en cours</span>`);
        } else {
            parts.push(`<span class="race-badge" style="border-color:#3b402f;color:var(--muted);background:transparent">Gène latent</span>`);
        }
        parts.push(`<span>${nightIcon}</span>`);
    }

    el.innerHTML = parts.join('');
}

// ─── JOUEURS PROCHES (onglet inventaire) ──────────────────────────────────────

function renderNearbyPlayers() {
    const el = document.getElementById('nearbyPlayersPanel');
    if (!el) return;

    const players = state.nearbyCharacters?.filter(p => !p.is_self) ?? [];
    if (!players.length) {
        el.innerHTML = '';
        return;
    }

    el.innerHTML = `
        <div class="nearby-panel">
            <div class="nearby-panel-title">Joueurs proches (${players.length})</div>
            ${players.map(p => `
                <div class="player-row">
                    <span>
                        <span class="player-dot"></span>
                        <strong>${p.name}</strong>
                        <span class="player-race ms-1">${p.race ?? ''}</span>
                    </span>
                    <span class="d-flex gap-1">
                        <button class="btn btn-xs btn-outline-secondary" onclick="openTradeWithPlayer('${p.name}')">Echange</button>
                        <button class="btn btn-xs btn-outline-danger" onclick="attackPlayer(${p.id})">Attaquer</button>
                    </span>
                </div>`).join('')}
        </div>`;
}

async function attackPlayer(targetId) {
    if (!confirm('Attaquer ce joueur ?')) return;
    try {
        const data = await api('attack', { method: 'POST', body: JSON.stringify({ target_id: targetId }) });
        log(data.message ?? 'Attaque effectuée.');
        if (data.bitten) log('Morsure transmise ! La fièvre commencera à agir...');
    } catch (e) {
        log(e.message);
    }
}

function openTradeWithPlayer(name) {
    openTradeFormWith(name);
}

async function dropItem(stackId, maxQty) {
    const input = document.getElementById(`drop_qty_${stackId}`);
    const qty = Math.min(maxQty, Math.max(1, parseInt(input?.value || '1')));
    try {
        const data = await api('inventory/drop', {
            method: 'POST',
            body: JSON.stringify({ stack_id: stackId, quantity: qty })
        });
        log(data.message ?? 'Items jetés.');
        refreshAll();
    } catch (e) {
        log(e.message);
    }
}

// ─── LOOT AU SOL ─────────────────────────────────────────────────────────────

function renderGroundLootPanel() {
    const el = document.getElementById('groundLootPanel');
    if (!el) return;

    if (!state.groundLoot.length) {
        el.innerHTML = '';
        return;
    }

    el.innerHTML = `<div class="nearby-panel-title mt-2">Loot au sol</div>` +
        state.groundLoot.map(loot => {
            const itemsHtml = loot.items.map(i => {
                const isCarte = i.item_key === 'carte_identite';
                return `<span class="loot-item-pill ${isCarte ? 'is-carte' : ''}">${i.item_name ?? i.item_key}${isCarte ? '' : ` ×${i.quantity}`}</span>`;
            }).join('');
            const owner = loot.owner_name ? `de <em>${loot.owner_name}</em>` : 'Origine inconnue';
            return `
                <div class="loot-card">
                    <div class="loot-card-header">
                        <strong>Butin — ${owner}</strong>
                        <button class="btn btn-xs btn-outline-warning" onclick="pickupGroundLoot(${loot.id})">Ramasser</button>
                    </div>
                    <div class="loot-items">${itemsHtml}</div>
                </div>`;
        }).join('');
}

function renderDeathScreen() {
    const el = document.getElementById('deathScreen');
    if (!el) return;

    const diedAt    = state.diedAt ? new Date(state.diedAt) : null;
    const windowEnd = diedAt ? new Date(diedAt.getTime() + 72 * 3600 * 1000) : null;
    const timeLeft  = windowEnd ? Math.max(0, windowEnd - Date.now()) : 0;
    const hoursLeft = Math.floor(timeLeft / 3_600_000);
    const minsLeft  = Math.floor((timeLeft % 3_600_000) / 60_000);
    const secsLeft  = Math.floor((timeLeft % 60_000) / 1_000);

    el.style.display = 'flex';
    el.innerHTML = `
        <div class="death-box">
            <div style="font-size:3rem;line-height:1;margin-bottom:.5rem">&#x2620;</div>
            <h2>Vous êtes mort</h2>
            <p style="color:#9a6060;margin:.5rem 0">${state.character?.name ?? ''} a rendu son dernier souffle.</p>
            <div class="death-timer">${hoursLeft}h ${String(minsLeft).padStart(2,'0')}m ${String(secsLeft).padStart(2,'0')}s</div>
            <p style="font-size:.82rem;color:#7a5050;margin:0 0 1rem">avant que la fenêtre de résurrection ne se referme</p>
            <hr>
            <p style="font-size:.82rem;color:#7a6060;line-height:1.5">
                Votre <strong style="color:#b09ad8">carte d'identité</strong> gît sur votre cadavre.<br>
                Si un joueur la récupère et réunit 4 participants autour d'un autel,<br>
                le rituel <strong style="color:#9060c8">Obscurs-né</strong> peut vous ramener.
            </p>
            <button class="btn btn-outline-danger btn-sm mt-2" onclick="confirmAbandon()">
                Abandonner (irréversible)
            </button>
        </div>`;

    // Mise à jour live du timer
    setTimeout(() => { if (state.isDead) renderDeathScreen(); }, 1000);
}

async function confirmAbandon() {
    if (!confirm('Abandonner votre personnage mort ? Cette action est irréversible — la résurrection ne sera plus possible.')) return;
    try {
        const data = await api('special/abandon-dead', { method: 'POST', body: '{}' });
        log(data.message ?? 'Personnage abandonné.');
        const el = document.getElementById('deathScreen');
        if (el) el.style.display = 'none';
        await refreshAll();
    } catch (e) {
        log(e.message);
    }
}

function renderHeldCartesPanel() {
    const el = document.getElementById('heldCartesPanel');
    if (!el) return;

    if (!state.heldCartes?.length) {
        el.innerHTML = '';
        return;
    }

    el.innerHTML = `<div class="nearby-panel-title mt-2">Cartes d'identité (${state.heldCartes.length})</div>` +
        state.heldCartes.map(c => `
            <div class="carte-card">
                <span class="carte-icon">📜</span>
                <div class="carte-info">
                    <strong>${c.dead_character_name}</strong>
                    <small>${c.dead_character_race ? c.dead_character_race + ' · ' : ''}Trouvée ${c.held_since ? 'le ' + new Date(c.held_since).toLocaleDateString() : ''}</small>
                </div>
                <button class="btn btn-xs btn-outline-warning" onclick="useCarteForRitual(${c.id})">Rituel</button>
            </div>`).join('');
}

async function useCarteForRitual(carteId) {
    if (!confirm('Initier le rituel Obscurs-né avec cette carte ? Vous paierez 200 or maintenant.')) return;
    try {
        const data = await api('special/obscur/initiate', { method: 'POST', body: JSON.stringify({ carte_identite_id: carteId }) });
        log(data.message ?? 'Rituel initié.');
        log(`ID du rituel : ${data.ritual_id} — partagez-le avec les autres participants.`);
        await refreshAll();
    } catch (e) {
        log(e.message);
    }
}

async function pickupGroundLoot(lootId) {
    try {
        const data = await api('ground-loot/pickup', { method: 'POST', body: JSON.stringify({ ground_loot_id: lootId }) });
        const names = (data.items ?? []).map(i => `${i.item_name ?? i.item_key} ×${i.quantity}`).join(', ');
        log(`Ramassé : ${names || 'rien'}`);
        await refreshAll();
    } catch (e) {
        log(e.message);
    }
}

function renderBuildMenu(recipes) {
    const invMap = new Map((state.lastInventory || []).map(s => [s.key, s.quantity]));
    const catOrder = {
        Survie: ['campfire', 'chest', 'tent'],
        Production: ['forge', 'sawmill', 'quarry', 'farm'],
        Defense: ['wall', 'guard_tower', 'barracks'],
        Ville: ['house', 'town_hall', 'market', 'warehouse'],
    };

    let html = `
        <section class="build-category">
            <div class="build-category-title">Territoire</div>
            <div class="build-card">
                <span class="build-icon">CL</span>
                <div class="build-card-info"><strong>Claim</strong><small>5×5 — 1 par joueur</small></div>
                <button class="btn btn-xs btn-warning" onclick="selectClaimPlan()">Placer</button>
            </div>
        </section>`;

    const placed = new Set();
    Object.entries(catOrder).forEach(([cat, keys]) => {
        const catRecipes = recipes.filter(r => keys.includes(r.result || r.key));
        if (!catRecipes.length) return;
        catRecipes.forEach(r => placed.add(r.key));
        html += `<section class="build-category">
            <div class="build-category-title">${cat}</div>
            ${catRecipes.map(r => buildCardHtml(r, invMap)).join('')}
        </section>`;
    });

    const other = recipes.filter(r => !placed.has(r.key));
    if (other.length) {
        html += `<section class="build-category">
            <div class="build-category-title">Autre</div>
            ${other.map(r => buildCardHtml(r, invMap)).join('')}
        </section>`;
    }

    document.getElementById('builds').innerHTML = html;
}

function buildCardHtml(recipe, invMap) {
    const ingredients = recipe.ingredients.map(i => `${i.item} ×${i.quantity}`).join(', ');
    const size = buildingSizes[recipe.result] || { width: 1, height: 1 };
    const allOk = invMap
        ? recipe.ingredients.every(i => (invMap.get(i.key) ?? 0) >= i.quantity)
        : false;
    return `
        <div class="build-card">
            <span class="build-icon">${buildingIcons[recipe.result] || 'B'}</span>
            <div class="build-card-info">
                <strong>${recipe.name}</strong>
                <small>${size.width}×${size.height} · niv. ${recipe.required_level} · ${recipe.seconds}s</small>
                <small>${ingredients || '—'}</small>
            </div>
            <button class="btn btn-xs btn-warning" onclick="selectBuildPlan('${recipe.key}')">Placer</button>
        </div>`;
}

function buildingCategory(key) {
    if (['campfire', 'chest', 'tent'].includes(key)) return 'Survie';
    if (['forge', 'sawmill', 'quarry', 'farm'].includes(key)) return 'Production';
    if (['wall', 'guard_tower', 'barracks'].includes(key)) return 'Defense';
    return 'Ville';
}

function renderMiningProgress() {
    const panel = document.getElementById('miningPanel');
    if (state.gatheringAction) {
        const start = new Date(state.gatheringAction.started_at).getTime();
        const end = new Date(state.gatheringAction.ends_at).getTime();
        const now = Date.now();
        const progress = Math.min(100, Math.max(0, ((now - start) / Math.max(1, end - start)) * 100));
        const remaining = Math.max(0, Math.ceil((end - now) / 1000));
        panel.classList.remove('d-none');
        document.getElementById('miningTarget').textContent = `Recolte: ${state.gatheringAction.resource_name}`;
        document.getElementById('miningTimer').textContent = formatDuration(remaining);
        document.getElementById('miningProgress').style.width = `${progress}%`;
        document.getElementById('miningDetails').textContent = state.gatheringAction.biome_label || 'Terrain actuel';

        if (remaining === 0) {
            refreshMovement();
        }
        return;
    }

    if (!state.miningAction) {
        panel.classList.add('d-none');
        return;
    }

    const start = new Date(state.miningAction.started_at).getTime();
    const end = new Date(state.miningAction.ends_at).getTime();
    const now = Date.now();
    const progress = Math.min(100, Math.max(0, ((now - start) / Math.max(1, end - start)) * 100));
    const remaining = Math.max(0, Math.ceil((end - now) / 1000));
    const isSearch = state.miningAction.type === 'search';
    const zone = state.miningAction.zone;

    panel.classList.remove('d-none');
    if (isSearch) {
        document.getElementById('miningTarget').textContent = `Recherche : ${state.miningAction.search_resource_type || '...'}`;
        document.getElementById('miningDetails').textContent = 'Exploration du secteur en cours...';
    } else {
        document.getElementById('miningTarget').textContent = zone ? `Extraction : ${zone.resource_type}` : 'Minage';
        document.getElementById('miningDetails').textContent = zone
            ? `Gisement — réserve ${zone.quantite_restante}/${zone.quantite_totale}`
            : 'Extraction en cours';
    }
    document.getElementById('miningTimer').textContent = formatDuration(remaining);
    document.getElementById('miningProgress').style.width = `${progress}%`;

    if (remaining === 0) {
        refreshMovement();
    }
}

function renderProfessionTree(skills, recipes, tree) {
    if (!state.professionSelection.locked) {
        renderProfessionSelection(tree, recipes);
        return;
    }

    const skillMap = new Map(skills.map(skill => [skill.key, skill]));
    const recipeMap = new Map();
    recipes.forEach(recipe => {
        if (!recipe.profession_key) return;
        if (!recipeMap.has(recipe.profession_key)) recipeMap.set(recipe.profession_key, []);
        recipeMap.get(recipe.profession_key).push(recipe);
    });

    document.getElementById('skills').innerHTML = `
        <div class="profession-board">
            <div class="profession-tree">
                ${tree.map((category, index) => categoryHtml(category, index, skillMap, recipeMap)).join('')}
            </div>
            <aside id="professionDetail" class="profession-detail">
                <span class="detail-kicker">Arbre des metiers</span>
                <strong>Selectionnez un metier</strong>
                <small>Consultez les bonus, les deblocages et les specialisations possibles.</small>
            </aside>
        </div>
    `;
}

function renderProfessionSelection(tree, recipes) {
    const selected = state.professionSelection.selected || [];
    state.professionDraft = new Set([...selected, ...state.professionDraft].slice(0, state.professionSelection.max));
    document.getElementById('skills').innerHTML = `
        <div class="profession-board">
            <div class="profession-tree">
                <div class="placement-hint">Métier sélectionné : <strong id="professionPickCount">${state.professionDraft.size}</strong> / ${state.professionSelection.max} — <small>Ce choix est permanent.</small></div>
                ${tree.map(category => `
                    <section class="profession-category open">
                        <button class="profession-category-head" onclick="toggleProfessionCategory(this)">
                            <span class="profession-category-sigil">${category.sigil}</span>
                            <span><strong>${category.name}</strong><small>${category.professions.length} metiers</small></span>
                        </button>
                        <div class="profession-branches">
                            ${category.professions.map(profession => selectionProfessionHtml(category, profession, recipes)).join('')}
                        </div>
                    </section>
                `).join('')}
            </div>
            <aside class="profession-detail">
                <span class="detail-kicker">Choix du métier</span>
                <strong>Sélectionnez 1 métier principal</strong>
                <small>Ce choix est définitif. Votre personnage ne pourra progresser que dans ce métier.</small>
                <button class="btn btn-sm btn-warning mt-3" onclick="validateProfessionSelection()">Valider mon métier</button>
            </aside>
        </div>
    `;
}

function selectionProfessionHtml(category, profession, recipes) {
    const picked = state.professionDraft.has(profession.key);
    const related = recipes.filter(recipe => recipe.profession_key === profession.key).slice(0, 4).map(recipe => recipe.name).join(', ') || (profession.branches || []).slice(0, 3).join(', ');
    return `
        <button class="profession-node ${picked ? 'active' : ''}" onclick="toggleProfessionPick('${profession.key}')">
            <span class="profession-node-icon">${profession.sigil}</span>
            <span class="profession-node-main">
                <span class="profession-node-title">${profession.name}</span>
                <span class="profession-node-meta">${category.name} - ${related}</span>
            </span>
            <span class="profession-node-unlocks">${picked ? 'OK' : '+'}</span>
        </button>
    `;
}

function toggleProfessionPick(key) {
    if (state.professionDraft.has(key)) {
        state.professionDraft.delete(key);
    } else {
        // max=1 : on remplace la sélection précédente
        state.professionDraft.clear();
        state.professionDraft.add(key);
    }
    renderProfessionTree([], state.recipes, state.professionTree);
}

async function validateProfessionSelection() {
    if (state.professionDraft.size !== state.professionSelection.max) {
        log(`Sélectionnez exactement ${state.professionSelection.max} métier.`);
        return;
    }

    try {
        await api('professions/select', { method: 'POST', body: JSON.stringify({ professions: Array.from(state.professionDraft) }) });
        log('Metiers valides.');
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

function categoryHtml(category, index, skillMap, recipeMap) {
    const open = index === 0 ? 'open' : '';
    return `
        <section class="profession-category ${open}">
            <button class="profession-category-head" onclick="toggleProfessionCategory(this)">
                <span class="profession-category-sigil">${category.sigil}</span>
                <span><strong>${category.name}</strong><small>${category.professions.length} metiers</small></span>
            </button>
            <div class="profession-branches">
                ${category.professions.map(profession => professionNodeHtml(category, profession, skillMap, recipeMap)).join('')}
            </div>
        </section>
    `;
}

function professionNodeHtml(category, profession, skillMap, recipeMap) {
    const skill = skillMap.get(profession.key) || { key: profession.key, name: profession.name, tree: category.name, level: 0, xp: 0, next_level_xp: 100, specialized: false };
    const progress = xpProgress(skill);
    const locked = profession.prerequisite && skill.level <= 1;
    const unlockedCount = (profession.unlocks || []).filter(unlock => skill.level >= unlock.level).length;
    const totalUnlocks = (profession.unlocks || []).length;
    const payload = encodeURIComponent(JSON.stringify({ category: category.name, profession, skill, recipes: recipeMap.get(profession.key) || [] }));
    const xpColor = skill.level >= 20 ? '#c8a24a' : skill.level >= 10 ? '#8aa15b' : '#4a7a3a';

    return `
        <button class="profession-node ${locked ? 'locked' : ''}" data-profession="${payload}" onclick="selectProfession(this)">
            <span class="profession-node-icon">${profession.sigil}</span>
            <span class="profession-node-main">
                <span class="profession-node-title">${profession.name}</span>
                <span class="profession-node-meta">Niv. ${skill.level} · ${skill.xp} / ${skill.next_level_xp} XP</span>
                <span class="profession-xp"><span style="width:${progress}%;background:${xpColor}"></span></span>
            </span>
            <span class="profession-node-unlocks" title="${unlockedCount}/${totalUnlocks} jalons">${unlockedCount}/${totalUnlocks}</span>
        </button>`;
}

function xpProgress(skill) {
    const currentLevelStart = Math.max(0, (skill.level - 1) * 100);
    const current = Math.max(0, skill.xp - currentLevelStart);
    const needed = Math.max(100, skill.next_level_xp - currentLevelStart);
    return Math.min(100, Math.round((current / needed) * 100));
}

function toggleProfessionCategory(button) {
    button.closest('.profession-category').classList.toggle('open');
}

function selectProfession(button) {
    document.querySelectorAll('.profession-node.active').forEach(node => node.classList.remove('active'));
    button.classList.add('active');

    const data = JSON.parse(decodeURIComponent(button.dataset.profession));
    const { category, profession, skill, recipes } = data;
    const progress = xpProgress(skill);
    const unlocked = (profession.unlocks || []).filter(unlock => skill.level >= unlock.level);
    const nextUnlock = (profession.unlocks || []).find(unlock => skill.level < unlock.level);
    const bonuses = currentBonuses(skill.level, profession);

    document.getElementById('professionDetail').innerHTML = `
        <span class="detail-kicker">${category}</span>
        <div class="detail-title-row">
            <span class="profession-node-icon large">${profession.sigil}</span>
            <div><strong>${profession.name}</strong><small>Niveau ${skill.level}</small></div>
        </div>
        <div class="detail-xp-row">
            <span>${skill.xp} / ${skill.next_level_xp} XP</span>
            <span>${progress}%</span>
        </div>
        <span class="profession-xp detail"><span style="width:${progress}%"></span></span>
        ${profession.prerequisite ? `<div class="condition-box">Prérequis : ${profession.prerequisite}</div>` : ''}
        <div class="detail-section">
            <strong>Bonus actifs</strong>
            ${bonuses.filter(b => !b.startsWith('+0%')).map(b => `<div style="font-size:.75rem;color:var(--muted);margin:2px 0">${b}</div>`).join('') || '<small>Aucun bonus encore.</small>'}
        </div>
        <div class="detail-section">
            <strong>Déblocages</strong>
            <div style="display:flex;flex-wrap:wrap;gap:3px;margin-top:4px">
                ${(profession.unlocks || []).map(u => {
                    const done = skill.level >= u.level;
                    return `<span class="unlock-pill ${done ? 'unlocked' : 'locked'}">${u.level > 0 ? `Niv.${u.level} ` : ''}${u.label}</span>`;
                }).join('') || '<small>Aucun.</small>'}
            </div>
        </div>
        <div class="detail-section">
            <strong>Branches</strong>
            <div class="branch-list mt-1">${(profession.branches || []).map(b => `<span>${b}</span>`).join('') || '<small>—</small>'}</div>
        </div>
        <div class="detail-section">
            <strong>Spécialisations</strong>
            <div class="specialization-grid mt-1">${(profession.specializations || []).map(s => `<span>${s.name || s}<small style="display:block">Niv. ${s.required_level || 20}</small></span>`).join('') || '<small>—</small>'}</div>
        </div>
        ${recipes.length ? `<div class="detail-section">
            <strong>Recettes liées</strong>
            <div style="display:flex;flex-direction:column;gap:2px;margin-top:4px">
                ${recipes.slice(0, 8).map(r => `<span style="font-size:.72rem;color:var(--muted)">${r.name} <span style="color:#5a7030">· niv. ${r.required_level}</span></span>`).join('')}
            </div>
        </div>` : ''}
        <div class="detail-section">
            <small style="color:var(--muted)">${profession.economic_role || ''}</small>
        </div>`;
}

function currentBonuses(level, profession) {
    const quality = Math.floor(level / 5) * 2;
    const quantity = Math.floor(level / 10) * 3;
    const speed = Math.floor(level / 15) * 2;
    const labels = (profession.bonus_labels || []).map(label => `+${label}`);
    labels.push(`+${quality}% qualite`, `+${quantity}% rendement`, `+${speed}% vitesse`);

    if (profession.key === 'miner') labels.push('Acces progressif aux minerais rares');
    if (profession.key === 'builder' || profession.key === 'architect' || profession.key === 'mason') labels.push('Meilleure durabilite des structures');
    if (profession.key === 'merchant' || profession.key === 'governor' || profession.key === 'diplomat') labels.push('Bonus economie, villes et diplomatie');

    return labels;
}

function renderList(id, rows, html) {
    document.getElementById(id).innerHTML = rows.length
        ? rows.map(row => `<div class="row-item">${html(row)}</div>`).join('')
        : '<div class="row-item"><div><strong>Vide</strong></div></div>';
}

function recipeHtml(recipe, action) {
    // Fallback pour renderList générique (non utilisé pour craft)
    const ingredients = recipe.ingredients.map(i => `${i.item} ×${i.quantity}`).join(', ');
    const reasons = [];
    if (!recipe.profession_selected) reasons.push('métier non sélectionné');
    if (!recipe.level_available) reasons.push(`niv. ${recipe.required_level} requis`);
    if (recipe.station_key && !recipe.station_available) reasons.push(recipe.station_key + ' requis');
    const disabled = (reasons.length || !recipe.ingredients_available) ? 'disabled' : '';
    const button = action === 'craft'
        ? `<button class="btn btn-sm btn-warning" ${disabled} onclick="craft('${recipe.key}')">Craft</button>`
        : `<button class="btn btn-sm btn-warning" onclick="build('${recipe.key}')">Build</button>`;
    return `<div><strong>${recipe.name}</strong><br><small>${ingredients} · ${recipe.seconds}s${reasons.length ? ' · ' + reasons.join(', ') : ''}</small></div>${button}`;
}

// ─── CRAFT PANEL ─────────────────────────────────────────────────────────────

function renderCraftPanel(recipes) {
    const el = document.getElementById('crafts');
    if (!el) return;

    if (!recipes.length) {
        el.innerHTML = '<div class="p-3"><small class="text-muted">Aucune recette. Sélectionnez vos métiers d\'abord.</small></div>';
        return;
    }

    const invMap = new Map((state.lastInventory || []).map(s => [s.key, s.quantity]));

    // Grouper par métier
    const groups = new Map();
    recipes.forEach(r => {
        const key = r.profession || 'Général';
        if (!groups.has(key)) groups.set(key, []);
        groups.get(key).push(r);
    });

    let html = '<div class="p-2">';
    groups.forEach((items, profName) => {
        html += `<div class="craft-section">
            <div class="craft-section-title">${profName}</div>
            ${items.map(r => craftCardHtml(r, invMap)).join('')}
        </div>`;
    });
    html += '</div>';
    el.innerHTML = html;
}

function craftCardHtml(recipe, invMap) {
    const reasons = [];
    if (!recipe.profession_selected) reasons.push('métier non sélectionné');
    if (!recipe.level_available) reasons.push(`niv. ${recipe.required_level} requis`);
    if (recipe.station_key && !recipe.station_available) reasons.push(recipe.station_key + ' requis à proximité');
    const blocked = reasons.length > 0;

    const ingredientPills = recipe.ingredients.map(i => {
        const have = invMap.get(i.key) ?? 0;
        const ok = have >= i.quantity;
        return `<span class="ingr-pill ${ok ? 'ok' : 'miss'}">${i.item} ×${i.quantity}</span>`;
    }).join('') || '<span class="ingr-pill">—</span>';

    const allIngrOk = recipe.ingredients.every(i => (invMap.get(i.key) ?? 0) >= i.quantity);
    const canCraft = !blocked && allIngrOk;

    const stationLabel = recipe.station_key
        ? `<span class="${recipe.station_available ? 'recipe-station-ok' : 'recipe-station-req'}"> · ${recipe.station_available ? '✓' : '⚙'} ${recipe.station_key}</span>`
        : '';

    return `<div class="recipe-card ${blocked ? 'recipe-blocked' : ''}">
        <div class="recipe-card-head">
            <div>
                <strong>${recipe.name}</strong>
                <span class="recipe-meta">Niv. ${recipe.required_level} · ${recipe.seconds}s${stationLabel}</span>
            </div>
            <button class="btn btn-xs btn-warning flex-shrink-0" ${canCraft ? '' : 'disabled'} onclick="craft('${recipe.key}')">Craft</button>
        </div>
        <div class="recipe-ingredients">${ingredientPills}</div>
        ${blocked ? `<div class="recipe-block-reason">${reasons.join(' · ')}</div>` : ''}
    </div>`;
}

canvas.addEventListener('click', async event => {
    const world = eventToWorld(event);
    const { x, y } = eventToTile(event);

    if (state.buildPlan) {
        await placeBuildPlan(x, y);
        return;
    }

    const clickedPlayer = playerAt(world.x, world.y);
    if (clickedPlayer) {
        showPlayerInfo(clickedPlayer);
        return;
    }

    const building = buildingAt(x, y);
    if (building) {
        await selectBuilding(building);
        return;
    }

    if (state.claimPlan) {
        await placeClaim(x, y);
        return;
    }

    const claim = claimAt(x, y);
    if (claim) {
        await selectClaim(claim);
        // pas de return : on laisse aussi le mouvement se déclencher
    }

    state.selected = { x, y };
    state.selectedBuilding = null;
    renderCurrentResourceInfo();
    renderMovementPanel();
    draw();
});

canvas.addEventListener('mousemove', event => {
    if (state.isPanning && state.panStart) {
        const size = state.mapChunks.pixelsPerKmX * state.zoom;
        const sizeY = size * mapUnitRatioY();
        state.cameraOffset.x = state.panStart.offsetX + ((event.clientX - state.panStart.x) / size);
        state.cameraOffset.y = state.panStart.offsetY + ((event.clientY - state.panStart.y) / sizeY);
        draw();
        return;
    }
    state.hoverTile = eventToTile(event);
    const world = eventToWorld(event);
    const hoveredPlayer = playerAt(world.x, world.y);
    const prevHover = state.hoveredPlayer;
    state.hoveredPlayer = hoveredPlayer || null;

    const tile = state.tiles.get(`${state.hoverTile.x}:${state.hoverTile.y}`);
    if (hoveredPlayer) {
        canvas.style.cursor = 'pointer';
    } else {
        canvas.style.cursor = tileIsBlocked(state.hoverTile.x, state.hoverTile.y, tile) ? 'not-allowed' : (state.buildPlan || state.claimPlan ? 'crosshair' : 'default');
    }
    if (state.buildPlan || state.claimPlan || hoveredPlayer || prevHover) draw();
});

canvas.addEventListener('wheel', event => {
    event.preventDefault();
    const delta = event.deltaY > 0 ? -0.1 : 0.1;
    state.zoom = Math.min(2.2, Math.max(0.08, state.zoom + delta));
    draw();
}, { passive: false });

canvas.addEventListener('mousedown', event => {
    if (event.button !== 2 && !event.shiftKey) return;
    state.isPanning = true;
    state.panStart = {
        x: event.clientX,
        y: event.clientY,
        offsetX: state.cameraOffset.x,
        offsetY: state.cameraOffset.y,
    };
});

window.addEventListener('mouseup', () => {
    state.isPanning = false;
    state.panStart = null;
});

canvas.addEventListener('contextmenu', event => {
    event.preventDefault();
    if (state.claimPlan) {
        state.claimPlan = false;
        log('Placement claim annulé.');
        draw();
    }
});

function eventToTile(event) {
    const rect = canvas.getBoundingClientRect();
    const pos = characterPosition();
    const size = state.mapChunks.pixelsPerKmX * state.zoom;
    const sizeY = size * mapUnitRatioY();
    const cols = Math.ceil(canvas.width / size);
    const rows = Math.ceil(canvas.height / sizeY);
    const originX = pos.x - cols / 2 - state.cameraOffset.x;
    const originY = pos.y - rows / 2 - state.cameraOffset.y;

    return {
        x: Math.floor(originX + ((event.clientX - rect.left) / size)),
        y: Math.floor(originY + ((event.clientY - rect.top) / sizeY)),
    };
}

function eventToWorld(event) {
    const rect = canvas.getBoundingClientRect();
    const pos = characterPosition();
    const size = state.mapChunks.pixelsPerKmX * state.zoom;
    const sizeY = size * mapUnitRatioY();
    const cols = Math.ceil(canvas.width / size);
    const rows = Math.ceil(canvas.height / sizeY);
    const originX = pos.x - cols / 2 - state.cameraOffset.x;
    const originY = pos.y - rows / 2 - state.cameraOffset.y;

    return {
        x: originX + ((event.clientX - rect.left) / size),
        y: originY + ((event.clientY - rect.top) / sizeY),
    };
}

function playerAt(worldX, worldY) {
    if (!state.nearbyCharacters?.length) return null;
    const size = state.mapChunks.pixelsPerKmX * state.zoom;
    const worldThreshold = 14 / size;

    return state.nearbyCharacters.find(c => {
        return Math.hypot(Number(c.px) - worldX, Number(c.py) - worldY) <= worldThreshold;
    }) || null;
}

function showPlayerInfo(c) {
    const label = c.identified ? '<span style="color:#eab308">Identifié</span>' : '<span style="color:#ef4444">Inconnu</span>';
    document.getElementById('tileInfo').innerHTML =
        `<strong>${c.name}</strong> ${label}
        <button class="btn btn-sm btn-outline-warning ms-2" style="padding:0 7px;font-size:11px" onclick="openTradeFormWith('${c.name}')">Échanger</button>`;
}

function openTradeFormWith(name) {
    document.getElementById('tradeReceiverName').value = name;
    openTradeForm();
}

function drawNearbyPlayers(originX, originY, size) {
    if (!state.nearbyCharacters?.length) return;
    const myPos = characterPosition();
    const radius = Math.max(4, 7 * state.zoom);
    const labelZoom = 0.12;

    state.nearbyCharacters.forEach(c => {
        const cx = Number(c.px);
        const cy = Number(c.py);
        if (Math.hypot(cx - myPos.x, cy - myPos.y) > 5) return;

        const screen = worldToScreen(cx, cy, originX, originY, size);

        // Couleurs : même groupe = vert, même guilde = bleu-violet, identifié = jaune, inconnu = rouge
        let color, border;
        if (c.same_group) {
            color = '#22c55e'; border = '#bbf7d0';
        } else if (c.same_guild) {
            color = '#818cf8'; border = '#c7d2fe';
        } else if (c.identified) {
            color = '#eab308'; border = '#fef9c3';
        } else {
            color = '#ef4444'; border = '#fee2e2';
        }

        ctx.save();
        ctx.fillStyle = color;
        ctx.strokeStyle = border;
        ctx.lineWidth = state.hoveredPlayer?.id === c.id ? 3 : Math.max(1.5, 2 * state.zoom);
        ctx.beginPath();
        ctx.arc(screen.x, screen.y, radius, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();

        if (c.identified && state.zoom >= labelZoom) {
            ctx.fillStyle = '#fff';
            ctx.font = `bold ${Math.max(9, 11 * state.zoom)}px system-ui`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';
            ctx.shadowColor = 'rgba(0,0,0,.75)';
            ctx.shadowBlur = 3;
            ctx.fillText(c.name, screen.x, screen.y - radius - 2);
            ctx.shadowBlur = 0;
        } else if (!c.identified && state.hoveredPlayer?.id === c.id) {
            ctx.fillStyle = '#fff';
            ctx.font = `${Math.max(9, 10 * state.zoom)}px system-ui`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';
            ctx.shadowColor = 'rgba(0,0,0,.75)';
            ctx.shadowBlur = 3;
            ctx.fillText('???', screen.x, screen.y - radius - 2);
            ctx.shadowBlur = 0;
        }

        ctx.restore();
    });
}

function buildingAt(x, y) {
    return null;
}

function claimAt(x, y) {
    return state.claims.find(claim => {
        const left = Number(claim.x);
        const top = Number(claim.y);
        const width = Number(claim.width_tiles || 5);
        const height = Number(claim.height_tiles || 5);

        return x >= left && x < left + width && y >= top && y < top + height;
    });
}

function currentTile() {
    const pos = characterPosition();

    return state.tiles.get(`${Math.floor(pos.x)}:${Math.floor(pos.y)}`);
}

function renderCurrentResourceInfo() {
    const tile = currentTile();
    if (!tile) return;

    const pos = characterPosition();
    const x = Math.floor(pos.x);
    const y = Math.floor(pos.y);
    const blocked = tileIsBlocked(x, y, tile);
    const terrain = state.currentTerrain && state.currentTerrain.x === x && state.currentTerrain.y === y
        ? state.currentTerrain
        : tile;
    const resourcePanel = !blocked ? renderResourceAvailability(terrain) : '';

    document.getElementById('tileInfo').innerHTML = `${x},${y} - ${terrain.biome_label || terrain.terrain}${resourcePanel}`;
}

function renderMovementPanel() {
    const panel = document.getElementById('movementPanel');
    const destination = document.getElementById('movementDestination');
    const status = document.getElementById('movementStatus');
    const button = document.getElementById('moveButton');
    const runButton = document.getElementById('runButton');
    const stopButton = document.getElementById('stopButton');

    if (!panel || !destination || !status || !button) return;

    if (!state.selected) {
        panel.classList.add('d-none');
        if (runButton) runButton.classList.add('d-none');
        if (stopButton) stopButton.classList.add('d-none');
        return;
    }

    panel.classList.remove('d-none');
    if (runButton) runButton.classList.toggle('d-none', !state.movement);
    if (stopButton) stopButton.classList.toggle('d-none', !state.movement);
    destination.textContent = `Destination ${state.selected.x},${state.selected.y}`;

    const tile = state.tiles.get(`${state.selected.x}:${state.selected.y}`);
    if (tileIsBlocked(state.selected.x, state.selected.y, tile)) {
        status.textContent = 'Zone inaccessible.';
        button.disabled = true;
        button.textContent = 'Bloque';
        button.className = 'btn btn-sm btn-outline-danger';
        if (runButton) runButton.disabled = true;
        return;
    }

    if (state.movement) {
        const remaining = Math.max(0, Math.ceil((new Date(state.movement.arrives_at).getTime() - Date.now()) / 1000));
        const movementMode = state.movement.mode || 'walk';
        const mode = movementMode === 'run' ? 'course 15 km/h' : 'marche 5 km/h';
        status.textContent = remaining ? `Trajet en cours: ${formatDuration(remaining)} - ${mode}` : 'Arrivee en cours.';
        button.disabled = false;
        button.textContent = 'Changer trajet';
        button.className = 'btn btn-sm btn-warning';
        if (runButton) {
            runButton.disabled = false;
            runButton.textContent = movementMode === 'run' ? 'Marcher' : 'Courir';
            runButton.className = movementMode === 'run'
                ? 'btn btn-sm btn-outline-warning'
                : 'btn btn-sm btn-outline-light';
        }
        return;
    }

    status.textContent = 'Destination valide. Lancez le deplacement.';
    button.disabled = false;
    button.textContent = 'Deplacer';
    button.className = 'btn btn-sm btn-warning';
    if (runButton) runButton.disabled = true;
}

function renderResourceAvailability(tile) {
    if (state.gatheringAction) {
        return '<div class="mt-2"><strong>Recolte en cours.</strong></div>';
    }

    let html = '';

    // Boutons de récolte (gathering)
    if (tile.resources?.length) {
        const buttons = tile.resources.map(r =>
            `<button class="btn btn-sm btn-outline-warning ms-1 mt-1" onclick="gather('${r.key}')">Récolter ${r.name}</button>`
        ).join('');
        html += `<div class="mt-2"><strong>Ressources disponibles ici :</strong><br>${buttons}</div>`;
    }

    // Boutons de recherche minérale — réservés au métier Mineur
    const isMiner = state.professionSelection?.selected?.includes('miner');
    if (!state.miningAction && isMiner) {
        const MINERALS = ['copper', 'coal', 'iron', 'silver', 'gold'];
        const LABELS   = { copper: 'Cuivre', coal: 'Charbon', iron: 'Fer', silver: 'Argent', gold: 'Or' };
        const searchBtns = MINERALS.map(m =>
            `<button class="btn btn-sm btn-outline-secondary ms-1 mt-1" onclick="searchMineral('${m}')">Chercher ${LABELS[m]} (1h)</button>`
        ).join('');
        html += `<div class="mt-2"><strong>⛏ Recherche de gisement :</strong><br>${searchBtns}</div>`;
    }

    if (!html) {
        html = '<div class="mt-2"><small>Aucune ressource exploitable ici.</small></div>';
    }

    return html;
}

function canPlaceAt(x, y) {
    const footprint = buildFootprint(state.buildPlan?.result, x, y);

    for (let dx = 0; dx < footprint.width; dx++) {
        for (let dy = 0; dy < footprint.height; dy++) {
            const tileX = footprint.x + dx;
            const tileY = footprint.y + dy;
            const tile = state.tiles.get(`${tileX}:${tileY}`);
            if (!tile) return { ok: false, reason: 'Case non chargee.' };
            if (tileIsBlocked(tileX, tileY, tile) || tile.terrain === 'mountain') return { ok: false, reason: 'Terrain invalide.' };
            if (buildingAt(tileX, tileY)) return { ok: false, reason: 'Collision batiment.' };
        }
    }

    if (!isNearFootprint(footprint)) return { ok: false, reason: 'Trop loin.' };

    return { ok: true };
}

function buildFootprint(key, x, y) {
    const size = buildingSizes[key] || { width: 1, height: 1 };

    return { x, y, width: size.width, height: size.height };
}

function isNearFootprint(footprint) {
    const pos = characterPosition();
    const right = footprint.x + footprint.width;
    const bottom = footprint.y + footprint.height;
    const closestX = Math.max(footprint.x, Math.min(pos.x, right));
    const closestY = Math.max(footprint.y, Math.min(pos.y, bottom));

    return Math.hypot(pos.x - closestX, pos.y - closestY) <= 1.5;
}

function selectBuildPlan(recipeKey) {
    const recipe = state.recipes.find(row => row.key === recipeKey);
    if (!recipe) return;
    state.buildPlan = recipe;
    log(`Placement selectionne: ${recipe.name}`);
    renderBuildMenu(state.recipes.filter(r => r.type === 'building'));
    draw();
}

function selectClaimPlan() {
    state.claimPlan = true;
    state.buildPlan = null;
    log('Placement claim: cliquez une zone marchable.');
    draw();
}

async function placeClaim(x, y) {
    try {
        const data = await api('claims', { method: 'POST', body: JSON.stringify({ x, y }) });
        state.claimPlan = false;
        state.selectedClaim = data.claim;
        log(`Claim pose: ${data.claim.name}`);
        await refreshAll();
        renderClaimPanel(data.claim);
    } catch (error) {
        log(error.message);
    }
}

async function placeBuildPlan(x, y) {
    const validation = canPlaceAt(x, y);
    if (!validation.ok) {
        log(validation.reason);
        draw();
        return;
    }

    try {
        const data = await api('build', { method: 'POST', body: JSON.stringify({ x, y, recipe: state.buildPlan.key }) });
        log(`Construction: ${data.building.name}`);
        state.buildPlan = null;
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

async function moveToSelected() {
    if (!state.selected) return;
    await moveTo(state.selected.x, state.selected.y);
}

async function moveTo(x, y) {
    const tile = state.tiles.get(`${x}:${y}`);
    if (tileIsBlocked(x, y, tile)) {
        log('Zone inaccessible.');
        return;
    }

    try {
        const data = await api('move', { method: 'POST', body: JSON.stringify({ x, y }) });
        state.movement = data.movement;
        state.selected = { x, y };
        log(`Deplacement vers ${x},${y}`);
        renderMovementPanel();
        draw();
    } catch (error) {
        log(error.message);
    }
}

async function toggleRunMode() {
    if (!state.movement) return;

    try {
        const data = await api('move/toggle-run', { method: 'POST' });
        state.movement = data.movement;
        log((state.movement.mode || 'walk') === 'run' ? 'Course activee.' : 'Marche activee.');
        renderMovementPanel();
        draw();
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

async function stopMovement() {
    if (!state.movement) return;

    try {
        await api('move/stop', { method: 'POST' });
        state.movement = null;
        log('Déplacement annulé.');
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

async function mineZone(zoneId) {
    try {
        const data = await api('mine', { method: 'POST', body: JSON.stringify({ zone_id: zoneId }) });
        state.miningAction = data.mining_action;
        log('Minage lancé — extraction en cours (1 heure).');
        draw();
    } catch (error) {
        log(error.message);
    }
}

async function searchMineral(resourceType) {
    try {
        const data = await api('mine/search', { method: 'POST', body: JSON.stringify({ resource_type: resourceType }) });
        state.miningAction = data.mining_action;
        log(`Recherche de ${resourceType} lancée (1 heure).`);
        draw();
    } catch (error) {
        log(error.message);
    }
}

async function gather(resource) {
    try {
        const data = await api('gather', { method: 'POST', body: JSON.stringify({ resource }) });
        state.gatheringAction = data.gathering_action;
        log(`Recolte lancee: ${data.gathering_action.resource_name}`);
        state.selected = null;
        state.selectedBuilding = null;
        draw();
    } catch (error) {
        log(error.message);
    }
}

async function craft(recipe) {
    try {
        const data = await api('craft', { method: 'POST', body: JSON.stringify({ recipe }) });
        log(`Craft: ${data.result.item} x${data.result.quantity}`);
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

async function build(recipe) {
    if (!state.selected) {
        log('Selectionnez une case adjacente.');
        return;
    }
    try {
        const data = await api('build', { method: 'POST', body: JSON.stringify({ ...state.selected, recipe }) });
        log(`Construction: ${data.building.name}`);
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

async function selectBuilding(building) {
    state.selectedBuilding = building;
    state.selected = { x: building.x, y: building.y };
    document.getElementById('tileInfo').innerHTML = `${building.x},${building.y} - ${building.name}`;
    renderMovementPanel();
    try {
        const data = await api(`buildings/${building.id}`);
        renderBuildingPanel(data);
    } catch (error) {
        log(error.message);
    }
    draw();
}

async function selectClaim(claim) {
    try {
        const data = await api(`claims/${claim.id}`);
        state.selectedClaim = data.claim;
        renderClaimPanel(data.claim);
    } catch (error) {
        log(error.message);
    }
}

function renderClaimPanel(claim) {
    const panel = document.getElementById('claimOverlay');
    panel.classList.remove('d-none');
    document.getElementById('claimName').textContent = claim.name;

    const roleLabel = { chief: '👑 Chef', member: '⚔️ Membre', visitor: '👁 Visiteur' }[claim.viewer_role] || '';
    document.getElementById('claimMeta').textContent = `Niv.${claim.level} · ${claim.width_tiles}×${claim.height_tiles} · ${claim.owner} · ${roleLabel}`;
    document.getElementById('claimCapacityBar').style.width = `${Math.min(100, (claim.used_area / Math.max(1, claim.capacity)) * 100)}%`;

    // Bâtiments construits
    document.getElementById('claimBuildings').innerHTML = claim.buildings.length
        ? claim.buildings.map(b => `<div class="claim-building-card">${b.name}<br><small>N${b.level} · ${b.width_tiles}×${b.height_tiles}</small></div>`).join('')
        : '<small style="color:var(--muted)">Aucun bâtiment construit.</small>';

    // Zone coffre + build — rendu selon le rôle
    const role = claim.viewer_role; // 'chief' | 'member' | 'visitor'
    renderClaimChestSection(claim, role);
    renderClaimParcelsSection(claim, role);
    renderClaimBuildSection(claim, role);
}

function renderClaimChestSection(claim, role) {
    const el = document.getElementById('claimChestSection');
    if (!el) return;

    let html = '<div style="border-top:1px solid #2a2a2a;margin-top:8px;padding-top:8px">';

    if (!claim.has_chest) {
        if (role === 'chief') {
            html += `<div style="color:#a89060;font-size:.8rem">
                ⚠️ Pas encore de coffre de chantier.<br>
                <small>Construisez un <strong>Coffre</strong> (gratuit, sans matériaux) pour débloquer les autres constructions.</small>
            </div>`;
        } else {
            html += `<div style="color:var(--muted);font-size:.8rem">Aucun coffre de chantier dans ce claim.</div>`;
        }
    } else {
        const chestItems = claim.chest || [];
        const itemsHtml = chestItems.length
            ? chestItems.map(it => `<div class="ingr-pill ok">${it.item} ×${it.quantity}</div>`).join('')
            : `<span style="color:var(--muted);font-size:.75rem">Coffre vide</span>`;

        html += `<div style="font-size:.78rem;font-weight:600;color:#a89060;margin-bottom:6px">🪵 Coffre de chantier</div>
                 <div style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:8px">${itemsHtml}</div>`;

        // Formulaire de dépôt : chef + membres de guilde
        if (role === 'chief' || role === 'member') {
            const invOptions = (state.lastInventory || [])
                .filter(s => s.type === 'resource')
                .map(s => `<option value="${s.key}">${s.item} ×${s.quantity}</option>`)
                .join('');

            if (invOptions) {
                html += `<div style="display:flex;gap:4px;align-items:center">
                    <select id="chestDepositItem" style="flex:1;background:#1a1a1a;color:#ccc;border:1px solid #333;border-radius:3px;padding:2px 5px;font-size:.75rem">
                        ${invOptions}
                    </select>
                    <input type="number" id="chestDepositQty" min="1" value="1"
                           style="width:46px;background:#1a1a1a;color:#ccc;border:1px solid #333;border-radius:3px;padding:2px 4px;font-size:.75rem;text-align:center">
                    <button onclick="depositToClaimChest(${claim.id})"
                            style="padding:2px 8px;font-size:.75rem;background:#1a2a10;border:1px solid #3a6020;color:#8ac060;border-radius:3px;cursor:pointer">
                        Déposer
                    </button>
                </div>`;
            } else {
                html += `<div style="font-size:.75rem;color:var(--muted)">Pas de ressources dans votre inventaire à déposer.</div>`;
            }
        }
    }

    html += '</div>';
    el.innerHTML = html;
}

function renderClaimParcelsSection(claim, role) {
    const el = document.getElementById('claimParcelsSection');
    if (!el) return;

    const parcels = claim.parcels || [];
    const maxParcels = claim.max_parcels || 10;
    const parcelTypes = claim.parcel_types || ['maison', 'atelier', 'magasin', 'champ'];
    const typeIcons = { maison: '🏠', atelier: '🔨', magasin: '🏪', champ: '🌾' };

    let html = '<div style="border-top:1px solid #2a2a2a;margin-top:8px;padding-top:8px">';
    html += `<div style="font-size:.78rem;font-weight:600;color:#a89060;margin-bottom:6px">🏘 Parcelles (${parcels.length}/${maxParcels})</div>`;

    if (parcels.length > 0) {
        html += '<div style="display:flex;flex-direction:column;gap:4px;margin-bottom:8px">';
        parcels.forEach(p => {
            const icon = typeIcons[p.type] || '📦';
            const ownerLabel = p.owner_name
                ? `<span style="color:#8ac060">${p.owner_name}</span>`
                : `<span style="color:var(--muted)">Libre</span>`;
            html += `<div style="display:flex;align-items:center;gap:6px;font-size:.78rem;background:#1a1a1a;padding:4px 6px;border-radius:4px">
                <span>${icon} ${p.type}</span>
                <span style="flex:1;text-align:right">${ownerLabel}</span>`;
            if (role === 'chief') {
                if (!p.owner_name) {
                    html += `<input id="assignName_${p.id}" placeholder="Nom du perso" style="width:100px;background:#111;color:#ccc;border:1px solid #333;border-radius:3px;padding:1px 4px;font-size:.72rem">
                             <button onclick="assignParcel(${claim.id},${p.id})" style="padding:1px 6px;font-size:.7rem;background:#1a2a10;border:1px solid #3a6020;color:#8ac060;border-radius:3px;cursor:pointer">Attribuer</button>`;
                } else {
                    html += `<button onclick="revokeParcel(${claim.id},${p.id})" style="padding:1px 6px;font-size:.7rem;background:#2a1010;border:1px solid #602020;color:#c06060;border-radius:3px;cursor:pointer">Révoquer</button>`;
                }
            }
            html += '</div>';
        });
        html += '</div>';
    } else {
        html += `<div style="color:var(--muted);font-size:.75rem;margin-bottom:8px">Aucune parcelle créée.</div>`;
    }

    if (role === 'chief' && parcels.length < maxParcels) {
        html += `<div style="display:flex;gap:4px;flex-wrap:wrap">`;
        parcelTypes.forEach(t => {
            html += `<button onclick="createParcel(${claim.id},'${t}')" style="padding:2px 8px;font-size:.72rem;background:#1a1a2a;border:1px solid #333;color:#aaa;border-radius:3px;cursor:pointer">${typeIcons[t]} ${t}</button>`;
        });
        html += '</div>';
    }

    html += '</div>';
    el.innerHTML = html;
}

async function createParcel(claimId, type) {
    try {
        const data = await api(`claims/${claimId}/parcels`, { method: 'POST', body: JSON.stringify({ type }) });
        state.selectedClaim = data.claim;
        renderClaimPanel(data.claim);
    } catch (e) { log(e.message); }
}

async function assignParcel(claimId, parcelId) {
    const name = document.getElementById(`assignName_${parcelId}`)?.value?.trim();
    if (!name) { log('Entrez un nom de personnage.'); return; }
    try {
        const data = await api(`claims/${claimId}/parcels/${parcelId}/assign`, { method: 'POST', body: JSON.stringify({ character_name: name }) });
        state.selectedClaim = data.claim;
        renderClaimPanel(data.claim);
    } catch (e) { log(e.message); }
}

async function revokeParcel(claimId, parcelId) {
    try {
        const data = await api(`claims/${claimId}/parcels/${parcelId}/revoke`, { method: 'POST' });
        state.selectedClaim = data.claim;
        renderClaimPanel(data.claim);
    } catch (e) { log(e.message); }
}

function renderClaimBuildSection(claim, role) {
    const el = document.getElementById('claimBuildSection');
    if (!el) return;

    // Seul le chef voit la section construction
    if (role !== 'chief') { el.innerHTML = ''; return; }

    const recipes  = state.recipes.filter(r => r.type === 'building');
    const chest    = claim.chest || [];
    const chestMap = new Map(chest.map(it => [it.key, it.quantity]));

    let listHtml = recipes.map(recipe => {
        // Le coffre de chantier ne s'affiche que s'il n'est pas encore construit
        if (recipe.result === 'chest' && claim.has_chest) return '';

        const isFirstChest = recipe.result === 'chest' && !claim.has_chest;
        let canBuild = false;
        let ingrHtml = '';

        if (isFirstChest) {
            ingrHtml = `<span class="ingr-pill ok">Gratuit — coffre de chantier</span>`;
            canBuild = true;
        } else if (!claim.has_chest) {
            ingrHtml = `<span class="ingr-pill miss">Coffre requis d'abord</span>`;
            canBuild = false;
        } else {
            canBuild = recipe.ingredients.every(i => (chestMap.get(i.key) ?? 0) >= i.quantity);
            ingrHtml = recipe.ingredients.map(i => {
                const have = chestMap.get(i.key) ?? 0;
                const ok   = have >= i.quantity;
                return `<span class="ingr-pill ${ok ? 'ok' : 'miss'}">${i.item} ${have}/${i.quantity}</span>`;
            }).join('');
        }

        const size = buildingSizes[recipe.result] || { width: 1, height: 1 };
        return `
            <div class="row-item">
                <div style="flex:1">
                    <strong>${recipe.name}</strong>
                    <small class="d-block" style="color:var(--muted)">${size.width}×${size.height} tuiles</small>
                    <div style="display:flex;flex-wrap:wrap;gap:3px;margin-top:4px">${ingrHtml}</div>
                </div>
                <button class="btn btn-sm btn-warning" ${canBuild ? '' : 'disabled'}
                        onclick="buildInClaim(${claim.id}, '${recipe.key}')">
                    Construire
                </button>
            </div>`;
    }).join('');

    el.innerHTML = `
        <div style="border-top:1px solid #2a2a2a;margin-top:8px;padding-top:6px">
            <button class="btn btn-sm btn-outline-warning w-100 mb-2" onclick="toggleClaimBuildList()">
                ⚒️ Construire dans le claim ▾
            </button>
            <div id="claimBuildList" class="claim-build-list d-none">${listHtml}</div>
        </div>`;
}

function toggleClaimBuildList() {
    document.getElementById('claimBuildList')?.classList.toggle('d-none');
}

async function depositToClaimChest(claimId) {
    const itemKey = document.getElementById('chestDepositItem')?.value;
    const qty     = parseInt(document.getElementById('chestDepositQty')?.value || '1');
    if (!itemKey || qty < 1) return;
    try {
        const data = await api(`claims/${claimId}/chest/deposit`, {
            method: 'POST',
            body: JSON.stringify({ item_key: itemKey, quantity: qty })
        });
        log(data.message ?? 'Dépôt effectué.');
        // Actualiser le panel claim avec le nouveau coffre
        const res = await api(`claims/${claimId}`);
        state.selectedClaim = res.claim;
        renderClaimPanel(res.claim);
        refreshAll();
    } catch (e) {
        log(e.message);
    }
}

function closeClaimPanel() {
    document.getElementById('claimOverlay')?.classList.add('d-none');
    state.selectedClaim = null;
}

async function buildInClaim(claimId, recipeKey) {
    try {
        const data = await api(`claims/${claimId}/build`, { method: 'POST', body: JSON.stringify({ recipe: recipeKey }) });
        state.selectedClaim = data.claim;
        renderClaimPanel(data.claim);
        await refreshAll();
        log('Batiment construit dans le claim.');
    } catch (error) {
        log(error.message);
    }
}

function renderBuildingPanel(data) {
    const panel = document.getElementById('buildingOverlay');
    const building = data.building;
    panel.classList.remove('d-none');
    document.getElementById('buildingName').textContent = building.name;
    document.getElementById('buildingMeta').textContent = `${building.owned ? 'Votre batiment' : 'Autre proprietaire'} - dur. ${building.durability} - stockage ${building.used_slots}/${building.storage_slots}`;
    document.getElementById('buildingActions').innerHTML = `
        <button class="btn btn-sm btn-warning" onclick="openBuildingStorage()">Ouvrir</button>
        <button class="btn btn-sm btn-outline-light" disabled>Deplacer</button>
        <button class="btn btn-sm btn-outline-danger" disabled>Detruire</button>
    `;
    renderBuildingStorage(building, data.storage, data.inventory);

    const marketEl = document.getElementById('marketPanel');
    const mintEl   = document.getElementById('mintPanel');
    marketEl.classList.add('d-none');
    mintEl.classList.add('d-none');

    if (building.key === 'market') {
        marketEl.classList.remove('d-none');
        renderMarketBuilding(building, data.inventory);
    }

    if (building.key === 'town_hall') {
        const mayorUserId = building.mayor_user_id;
        const myUserId    = state.character?.user_id;
        if (mayorUserId && myUserId && parseInt(mayorUserId) === parseInt(myUserId)) {
            mintEl.classList.remove('d-none');
            renderMintPanel();
        }
        // Bouton rejoindre la guilde (pour les non-membres)
        const guildBtn = renderGuildJoinButton(building);
        if (guildBtn) {
            mintEl.classList.remove('d-none');
            mintEl.insertAdjacentHTML('beforeend', guildBtn);
        }
    }
}

function openBuildingStorage() {
    document.getElementById('buildingStorage')?.scrollIntoView({ block: 'nearest' });
}

function renderBuildingStorage(building, storage, inventory) {
    const node = document.getElementById('buildingStorage');
    if (!building.storage_slots) {
        node.innerHTML = '<small>Ce batiment ne possede pas de stockage.</small>';
        return;
    }

    node.innerHTML = `
        <div class="storage-grid">
            <div class="storage-column">
                <strong>Inventaire joueur</strong>
                ${inventory.length ? inventory.map(stack => storageStackHtml(stack, 'to_building')).join('') : '<small>Vide</small>'}
            </div>
            <div class="storage-column">
                <strong>${building.name}</strong>
                <small>${storage.used_slots}/${storage.storage_slots} emplacements</small>
                ${storage.items.length ? storage.items.map(stack => storageStackHtml(stack, 'to_character')).join('') : '<small>Vide</small>'}
            </div>
        </div>
    `;
}

function storageStackHtml(stack, direction) {
    const label = direction === 'to_building' ? 'Deposer' : 'Prendre';
    return `
        <div class="storage-stack">
            <span><strong>${stack.item}</strong><small>x${stack.quantity}${stack.durability !== null ? ` - dur. ${stack.durability}` : ''}</small></span>
            <button class="btn btn-sm btn-outline-warning" onclick="transferBuildingStack('${direction}', ${stack.id}, 1)">${label}</button>
        </div>
    `;
}

async function transferBuildingStack(direction, stackId, quantity) {
    if (!state.selectedBuilding) return;
    try {
        const data = await api(`buildings/${state.selectedBuilding.id}/transfer`, {
            method: 'POST',
            body: JSON.stringify({ direction, stack_id: stackId, quantity }),
        });
        renderBuildingStorage(state.selectedBuilding, data.storage, data.inventory);
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

function closeBuildingPanel() {
    document.getElementById('buildingOverlay').classList.add('d-none');
    state.selectedBuilding = null;
    draw();
}

// ============================================================
// ZONE DETECTION FEEDBACK
// ============================================================

function renderNearbyMiningZones(zones) {
    const panel = document.getElementById('zonePanel');
    if (!panel) return;
    if (!zones || zones.length === 0) return;

    const LABELS = { stone: 'Pierre', copper: 'Cuivre', coal: 'Charbon', iron: 'Fer', silver: 'Argent', gold: 'Or' };
    const miningHtml = zones.map(z => {
        const label = LABELS[z.resource_type] || z.resource_type;
        const pct   = Math.round((z.quantite_restante / Math.max(1, z.quantite_totale)) * 100);
        const color = pct > 60 ? '#6ab56a' : pct > 25 ? '#c8a24a' : '#c44444';
        return `<div class="zone-entry">
            <strong>Gisement : ${label}</strong>
            <div style="font-size:.75rem;color:${color}">Réserve : ${z.quantite_restante}/${z.quantite_totale} (${pct}%)</div>
            <div>
                ${(() => {
                    const isMiner = state.professionSelection?.selected?.includes('miner');
                    if (state.miningAction) return `<span style="font-size:.75rem;color:var(--muted)">Extraction en cours...</span>`;
                    if (isMiner) return `<button class="btn btn-sm btn-outline-warning mt-1" onclick="mineZone(${z.id})">Extraire (1h)</button>`;
                    return '';
                })()}
            </div>
        </div>`;
    }).join('');

    // Ajouter au panel s'il y a déjà du contenu, sinon remplacer
    const existingMining = panel.querySelector('.mining-zones-section');
    if (existingMining) {
        existingMining.innerHTML = miningHtml;
    } else {
        const section = document.createElement('div');
        section.className = 'mining-zones-section';
        section.innerHTML = `<div class="zone-header">⛏ Gisements accessibles</div>${miningHtml}`;
        panel.appendChild(section);
        panel.classList.remove('d-none');
    }
}

function showMiningNotif(msg) {
    const el = document.getElementById('miningNotif') || (() => {
        const d = document.createElement('div');
        d.id = 'miningNotif';
        d.style.cssText = 'position:fixed;bottom:16px;right:16px;z-index:999;background:#6a4a10;border:1px solid #c8a24a;color:#f0d890;padding:8px 14px;border-radius:6px;font-size:.85rem;max-width:260px;box-shadow:0 4px 16px rgba(0,0,0,.6)';
        document.body.appendChild(d);
        return d;
    })();
    el.textContent = `⛏ ${msg}`;
    el.style.display = 'block';
    clearTimeout(el._timer);
    el._timer = setTimeout(() => { el.style.display = 'none'; }, 8000);
}

function renderZoneFeedback(zones, skills) {
    const panel = document.getElementById('zonePanel');
    if (!panel) return;

    if (!zones || zones.length === 0) {
        panel.classList.add('d-none');
        return;
    }

    const skillMap = {};
    (skills || []).forEach(s => { skillMap[s.key] = s.level; });

    const content = zones.map(zone => {
        const avail = zone.resources.filter(r => r.available && r.level_ok);
        const locked = zone.resources.filter(r => !r.available || !r.level_ok);
        const btns = avail.map(r => `
            <button class="btn btn-sm btn-outline-warning ms-1 mt-1" onclick="gatherZoneResource('${zone.code}', '${r.item_key}')">
                ${r.item_nom} x${r.rendement_unite} (${r.duree_secondes}s)
            </button>
        `).join('');
        const lockedTxt = locked.map(r => {
            const reason = !r.available ? `metier requis` : `niv. ${r.niveau_min} requis`;
            return `<span class="badge bg-secondary ms-1">${r.item_nom} (${reason})</span>`;
        }).join('');
        return `
            <div class="zone-entry">
                <strong>${zone.type} Q${zone.qualite}</strong>
                <div>${btns || '<small class="text-muted">Aucune ressource accessible.</small>'}${lockedTxt}</div>
            </div>
        `;
    }).join('');

    panel.innerHTML = `<div class="zone-header">Zone de recolte</div>${content}`;
    panel.classList.remove('d-none');
}

async function gatherZoneResource(zoneCode, itemKey) {
    try {
        const data = await api('gather', { method: 'POST', body: JSON.stringify({ resource: itemKey, zone_code: zoneCode }) });
        state.gatheringAction = data.gathering_action;
        log(`Recolte lancee: ${data.gathering_action.resource_name}`);
        draw();
    } catch (error) {
        log(error.message);
    }
}

// ============================================================
// PROPERTIES TAB
// ============================================================

async function loadProperties() {
    activateMainTab('panel-monde');
    showMondeSub('props');
    try {
        const data = await api('properties');
        state.ownedProperties = data.properties || [];
        renderProperties(state.ownedProperties);
    } catch (error) {
        log(error.message);
    }
}

function renderProperties(properties) {
    const el = document.getElementById('properties');
    if (!el) return;

    if (!properties || !properties.length) {
        el.innerHTML = '<div class="p-3"><small class="text-muted">Vous ne possédez aucune propriété.</small></div>';
        return;
    }

    el.innerHTML = '<div class="p-2 d-grid gap-2">' + properties.map(p => {
        const durPct = Math.round((p.durability / Math.max(1, p.max_durability)) * 100);
        const durColor = durPct > 60 ? '#c8a24a' : durPct > 30 ? '#c47a30' : '#c44444';
        return `
            <div class="property-card">
                <div class="property-card-head">
                    <span><strong>${p.name}</strong><span class="rank-badge">Niv. ${p.level}</span></span>
                    <small class="text-muted">${p.storage_kg} kg</small>
                </div>
                <div class="property-dur"><div class="property-dur-fill" style="width:${durPct}%;background:linear-gradient(90deg,${durColor}88,${durColor})"></div></div>
                <small class="text-muted d-block mt-1">
                    ${p.claim ? p.claim.name : 'Hors claim'} &middot;
                    Durabilité ${p.durability}/${p.max_durability}
                </small>
            </div>`;
    }).join('') + '</div>';
}

// ============================================================
// MARKET PANEL
// ============================================================

function renderMarketBuilding(building, inventory) {
    const el = document.getElementById('marketPanel');
    el.innerHTML = `
        <hr class="border-secondary my-2">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong>Marche</strong>
            <span class="badge bg-secondary">${formatCopper(state.walletCopper)}</span>
        </div>
        <div class="d-flex gap-1 mb-2">
            <button class="btn btn-sm btn-warning flex-fill" onclick="openMarketListings(${building.id})">Voir annonces</button>
            <button class="btn btn-sm btn-outline-warning flex-fill" onclick="openPostListingForm(${building.id})">Poster</button>
        </div>
        <div id="marketContent"></div>
    `;

    openMarketListings(building.id);
}

async function openMarketListings(buildingId) {
    const el = document.getElementById('marketContent');
    if (!el) return;
    el.innerHTML = '<small class="text-muted">Chargement...</small>';

    try {
        const data = await api(`buildings/${buildingId}/market`);
        const listings = data.data || [];

        if (!listings.length) {
            el.innerHTML = '<small class="text-muted">Aucune annonce active.</small>';
            return;
        }

        el.innerHTML = '<div class="py-1">' + listings.map(l => {
            const isMine = parseInt(l.seller_id) === parseInt(state.character?.id);
            return `<div class="market-listing">
                <div class="flex-grow-1 min-width-0">
                    <strong>${l.item?.name || l.item_id}</strong>
                    <small class="text-muted"> ×${l.quantity} · ${l.seller?.name || '?'}</small>
                </div>
                <span class="market-price">${formatCopper(l.price_copper)}</span>
                <div class="d-flex gap-1">
                    ${!isMine ? `<button class="btn btn-xs btn-warning" onclick="buyMarketListing(${buildingId}, ${l.id})">Acheter</button>` : ''}
                    ${isMine ? `<button class="btn btn-xs btn-outline-danger" onclick="cancelMarketListing(${buildingId}, ${l.id})">Retirer</button>` : ''}
                </div>
            </div>`;
        }).join('') + '</div>';
    } catch (error) {
        el.innerHTML = `<small class="text-danger">${error.message}</small>`;
    }
}

function openPostListingForm(buildingId) {
    const el = document.getElementById('marketContent');
    if (!el) return;

    const invOptions = (state.character ? [] : []).concat(
        document.getElementById('inventory')
            ? Array.from(document.querySelectorAll('#inventory .row-item') || []).map((_, i) => '')
            : []
    );

    const invData = state.lastInventory || [];
    const options = invData.map(row => `<option value="${row.id}" data-item-id="${row.id}">${row.item} x${row.quantity}</option>`).join('');

    el.innerHTML = `
        <div class="border border-secondary rounded p-2 mt-1">
            <strong class="small">Nouvelle annonce</strong>
            <select id="mktItemSel" class="form-select form-select-sm bg-secondary text-white border-secondary mt-1">${options || '<option disabled>Chargez votre inventaire</option>'}</select>
            <div class="input-group input-group-sm mt-1">
                <input type="number" id="mktQty" class="form-control bg-secondary text-white border-secondary" placeholder="Quantite" min="1" value="1">
                <input type="number" id="mktPrice" class="form-control bg-secondary text-white border-secondary" placeholder="Prix (cuivre)" min="1">
                <button class="btn btn-warning" onclick="submitPostListing(${buildingId})">Poster</button>
            </div>
        </div>
    `;
}

async function submitPostListing(buildingId) {
    const selEl = document.getElementById('mktItemSel');
    const qty   = parseInt(document.getElementById('mktQty')?.value);
    const price = parseInt(document.getElementById('mktPrice')?.value);

    if (!selEl || !qty || !price) { log('Remplissez tous les champs.'); return; }

    const itemId = parseInt(selEl.options[selEl.selectedIndex]?.dataset?.itemId || selEl.value);
    if (!itemId) { log('Selectionnez un item.'); return; }

    try {
        await api(`buildings/${buildingId}/market`, {
            method: 'POST',
            body: JSON.stringify({ item_id: itemId, quantity: qty, price_copper: price }),
        });
        log('Annonce postee.');
        await refreshAll();
        openMarketListings(buildingId);
    } catch (error) {
        log(error.message);
    }
}

async function buyMarketListing(buildingId, listingId) {
    try {
        await api(`buildings/${buildingId}/market/${listingId}/buy`, { method: 'POST' });
        log('Achat effectue.');
        await refreshAll();
        openMarketListings(buildingId);
    } catch (error) {
        log(error.message);
    }
}

async function cancelMarketListing(buildingId, listingId) {
    try {
        await api(`buildings/${buildingId}/market/${listingId}/cancel`, { method: 'POST' });
        log('Annonce retiree.');
        openMarketListings(buildingId);
    } catch (error) {
        log(error.message);
    }
}

// ============================================================
// MAYOR MINT PANEL
// ============================================================

function renderMintPanel() {
    const el = document.getElementById('mintPanel');
    const mintRecipes = state.recipes.filter(r =>
        r.station_key === 'town_hall' && ['REC-090', 'REC-091', 'REC-092'].includes(r.key)
    );

    if (!mintRecipes.length) {
        el.innerHTML = '';
        return;
    }

    el.innerHTML = `
        <hr class="border-secondary my-2">
        <strong class="small">Frapper monnaie (Maire)</strong>
        <div class="mt-1">
            ${mintRecipes.map(r => `
                <div class="row-item">
                    <div>
                        <strong>${r.name}</strong>
                        <br><small>${r.ingredients.map(i => i.item + ' x' + i.quantity).join(', ')} → ${r.result} - ${r.seconds}s</small>
                    </div>
                    <button class="btn btn-sm btn-warning" onclick="craft('${r.key}')">Frapper</button>
                </div>
            `).join('')}
        </div>
    `;
}

// ============================================================
// TRADE SYSTEM
// ============================================================

let tradeModal = null;

function openTradeForm() {
    if (!tradeModal) {
        tradeModal = new bootstrap.Modal(document.getElementById('tradeModal'));
    }

    document.getElementById('tradeInitForm').classList.remove('d-none');
    document.getElementById('tradeActiveView').classList.add('d-none');
    document.getElementById('tradeModalTitle').textContent = 'Proposer un echange';

    renderTradeNearbyList();
    tradeModal.show();
}

function renderTradeNearbyList() {
    const el = document.getElementById('tradeNearbyList');
    if (!el) return;

    if (!state.nearbyCharacters.length) {
        el.innerHTML = '<small class="text-muted">Aucun joueur proche (< 2km).</small>';
        return;
    }

    el.innerHTML = state.nearbyCharacters.map(c => `
        <button class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="initiateTradeWith('${c.name}')">
            ${c.name}
        </button>
    `).join('');
}

async function initiateTradeByName() {
    const name = document.getElementById('tradeReceiverName')?.value?.trim();
    if (!name) { log('Entrez un nom de personnage.'); return; }
    await initiateTradeWith(name);
}

async function initiateTradeWith(name) {
    try {
        const data = await api('trades', {
            method: 'POST',
            body: JSON.stringify({ receiver_name: name }),
        });
        state.activeTrade = data.trade;
        showTradeActiveView(data.trade);
    } catch (error) {
        log(error.message);
    }
}

function showTradeActiveView(trade) {
    document.getElementById('tradeInitForm').classList.add('d-none');
    document.getElementById('tradeActiveView').classList.remove('d-none');

    const myId = state.character?.id;
    const iAmInitiator = parseInt(trade.initiator_id) === parseInt(myId);
    document.getElementById('tradeMyLabel').textContent = 'Votre cote (' + (iAmInitiator ? trade.initiator?.name : trade.receiver?.name) + ')';
    document.getElementById('tradeTheirLabel').textContent = 'Cote de ' + (iAmInitiator ? trade.receiver?.name : trade.initiator?.name);
    document.getElementById('tradeModalTitle').textContent = 'Echange #' + trade.id;

    renderTradeSlots(trade);
    populateTradeItemSelect();
    populateTradeParcelleSelect();
}

function renderTradeSlots(trade) {
    const myId        = state.character?.id;
    const mySide      = parseInt(trade.initiator_id) === parseInt(myId) ? 'initiator' : 'receiver';
    const mySlots     = (trade.slots || []).filter(s => s.side === mySide);
    const theirSlots  = (trade.slots || []).filter(s => s.side !== mySide);

    document.getElementById('tradeMySlotsDiv').innerHTML = mySlots.length
        ? mySlots.map(s => tradeSlotHtml(s, true)).join('')
        : '<small class="text-muted">Aucun element.</small>';

    document.getElementById('tradeTheirSlotsDiv').innerHTML = theirSlots.length
        ? theirSlots.map(s => tradeSlotHtml(s, false)).join('')
        : '<small class="text-muted">Aucun element.</small>';

    const myConfirmed   = mySide === 'initiator' ? trade.confirmed_by_initiator : trade.confirmed_by_receiver;
    const theirConfirmed = mySide === 'initiator' ? trade.confirmed_by_receiver : trade.confirmed_by_initiator;
    const badge = document.getElementById('tradeStatusBadge');
    if (trade.status === 'confirmed') {
        badge.className = 'badge bg-success';
        badge.textContent = 'Echange confirme !';
    } else if (myConfirmed && theirConfirmed) {
        badge.className = 'badge bg-success';
        badge.textContent = 'Les deux parties ont confirme';
    } else if (myConfirmed) {
        badge.className = 'badge bg-info';
        badge.textContent = 'En attente de l\'autre joueur';
    } else {
        badge.className = 'badge bg-secondary';
        badge.textContent = 'En attente';
    }
}

function tradeSlotHtml(slot, isMine) {
    let label = '';
    if (slot.type === 'item') {
        label = `${slot.item?.name || 'Item'} x${slot.quantity}`;
    } else {
        label = `Parcelle: ${slot.claim_building?.name || '#' + slot.claim_building_id}`;
    }
    const removeBtn = isMine
        ? `<button class="btn btn-xs btn-outline-danger ms-1" style="padding:1px 5px;font-size:10px" onclick="removeTradeSl(${slot.id})">×</button>`
        : '';
    return `<div class="d-flex align-items-center mb-1">${label}${removeBtn}</div>`;
}

function populateTradeItemSelect() {
    const sel = document.getElementById('tradeItemSelect');
    if (!sel) return;

    const inv = state.lastInventory || [];
    sel.innerHTML = inv.length
        ? inv.map(row => `<option value="${row.id}" data-item-id="${row.id}">${row.item} x${row.quantity}</option>`).join('')
        : '<option disabled>Inventaire vide</option>';
}

function populateTradeParcelleSelect() {
    const sel = document.getElementById('tradeParcelleSelect');
    const btn = document.getElementById('tradeAddParcelleBtn');
    if (!sel || !btn) return;

    if (!state.ownedProperties.length) {
        btn.style.display = 'none';
        sel.style.display = 'none';
        return;
    }

    btn.style.display = '';
    sel.innerHTML = state.ownedProperties.map(p =>
        `<option value="${p.id}">${p.name} (${p.claim?.name || 'hors claim'})</option>`
    ).join('');
}

function toggleParcelleSelect() {
    const sel = document.getElementById('tradeParcelleSelect');
    if (!sel) return;

    if (sel.style.display === 'none') {
        sel.style.display = '';
        submitAddTradeParcelle();
    } else {
        sel.style.display = 'none';
    }
}

async function submitAddTradeItem() {
    if (!state.activeTrade) return;
    const sel = document.getElementById('tradeItemSelect');
    const qty = parseInt(document.getElementById('tradeItemQty')?.value || '1');
    if (!sel || !qty) return;

    const itemId = parseInt(sel.options[sel.selectedIndex]?.dataset?.itemId || sel.value);
    if (!itemId) return;

    try {
        await api(`trades/${state.activeTrade.id}/slots`, {
            method: 'POST',
            body: JSON.stringify({ type: 'item', item_id: itemId, quantity: qty }),
        });
        await refreshTradeState();
    } catch (error) {
        log(error.message);
    }
}

async function submitAddTradeParcelle() {
    if (!state.activeTrade) return;
    const sel = document.getElementById('tradeParcelleSelect');
    const claimBuildingId = parseInt(sel?.value);
    if (!claimBuildingId) return;

    try {
        await api(`trades/${state.activeTrade.id}/slots`, {
            method: 'POST',
            body: JSON.stringify({ type: 'parcelle', claim_building_id: claimBuildingId }),
        });
        await refreshTradeState();
    } catch (error) {
        log(error.message);
    }
}

async function removeTradeSl(slotId) {
    if (!state.activeTrade) return;
    try {
        await api(`trades/${state.activeTrade.id}/slots/${slotId}`, { method: 'DELETE' });
        await refreshTradeState();
    } catch (error) {
        log(error.message);
    }
}

async function confirmTrade() {
    if (!state.activeTrade) return;
    try {
        const data = await api(`trades/${state.activeTrade.id}/confirm`, { method: 'POST' });
        state.activeTrade = data.trade;
        if (state.activeTrade.slots) {
            renderTradeSlots(state.activeTrade);
        } else {
            await refreshTradeState();
        }
        if (data.trade.status === 'confirmed') {
            log('Echange confirme et execute !');
            await refreshAll();
        }
    } catch (error) {
        log(error.message);
    }
}

async function cancelTrade() {
    if (!state.activeTrade) return;
    try {
        await api(`trades/${state.activeTrade.id}/cancel`, { method: 'POST' });
        log('Echange annule.');
        state.activeTrade = null;
        if (tradeModal) tradeModal.hide();
        await refreshAll();
    } catch (error) {
        log(error.message);
    }
}

async function refreshTradeState() {
    if (!state.activeTrade) return;
    try {
        const data = await api(`trades/${state.activeTrade.id}`);
        state.activeTrade = data.trade;
        renderTradeSlots(data.trade);
    } catch (error) {
        log(error.message);
    }
}

// ============================================================
// GUILD SYSTEM
// ============================================================

async function openGuildTab() {
    activateMainTab('panel-monde');
    showMondeSub('guilde');
    const el = document.getElementById('guildPanel');
    if (!el) return;
    el.innerHTML = '<div class="row-item"><small>Chargement...</small></div>';

    if (!state.guild) {
        renderGuildNoMember(el);
        return;
    }

    if (state.guild.member) {
        try {
            const data = await api(`guilds/${state.guild.member.guild_id}`);
            renderGuildMemberPanel(el, data);
        } catch (e) {
            el.innerHTML = `<div class="row-item text-danger">${e.message}</div>`;
        }
        return;
    }

    if (state.guild.pending_request) {
        el.innerHTML = `
            <div class="row-item">
                <div>
                    <strong>Demande en attente</strong><br>
                    <small>Guilde : ${state.guild.pending_request.guild_name}</small><br>
                    <small class="text-warning">Le maire doit accepter votre demande.</small>
                </div>
            </div>`;
        return;
    }

    renderGuildNoMember(el);
}

function renderGuildNoMember(el) {
    el.innerHTML = `
        <div class="row-item">
            <div>
                <strong>Aucune guilde</strong><br>
                <small class="text-muted">Approchez une mairie pour rejoindre une guilde,<br>ou fondez un camp (mairie) pour en créer une.</small>
            </div>
        </div>`;
}

function renderGuildMemberPanel(el, guild) {
    const member = state.guild?.member;
    const isMaster = member?.is_master;
    const myGroupId = member?.group_id;

    // En-tête guilde
    let html = `<div class="p-2 d-grid gap-2">
        <div class="guild-header">
            <strong>${guild.name}</strong>
            <span class="rank-badge">${guild.city_level}</span>
            <div class="guild-meta">
                Chef : ${guild.guild_master.name}<br>
                Ville : ${guild.city_name}<br>
                Votre rang : <strong>${rankLabel(member?.rank)}</strong>
                ${member?.group_name ? ` · Groupe : <strong>${member.group_name}</strong>` : ''}
            </div>
        </div>`;

    // Groupes
    if (guild.groups.length) {
        html += `<div class="craft-section-title">Groupes (${guild.groups.length}/${guild.max_groups})</div>`;
        guild.groups.forEach(g => {
            const isMyGroup = g.id === myGroupId;
            html += `<div class="guild-group-card" ${isMyGroup ? 'style="border-color:#3a6a30"' : ''}>
                <div class="guild-group-head">
                    <div>
                        <strong>${g.name}</strong>
                        ${isMyGroup ? '<span class="rank-badge leader">Mon groupe</span>' : ''}
                        <span class="text-muted" style="font-size:.72rem"> · ${g.members.length}/${g.max_size}</span>
                    </div>
                    <small class="text-muted">Chef : ${g.leader ? g.leader.name : '—'}</small>
                </div>
                <div class="guild-group-body">
                    ${g.members.map(m => `
                        <div class="member-row">
                            <span>${m.name}<span class="rank-badge ${m.rank === 'group_leader' ? 'leader' : ''}">${rankLabel(m.rank)}</span></span>
                            ${isMaster ? `<div class="d-flex gap-1">
                                ${m.rank !== 'group_leader' ? `<button class="btn btn-xs btn-outline-secondary" onclick="setGroupLeader(${guild.id}, ${g.id}, ${m.id})">Chef</button>` : ''}
                                <button class="btn btn-xs btn-outline-secondary" onclick="removeMemberFromGroup(${guild.id}, ${g.id}, ${m.id})">−</button>
                                <button class="btn btn-xs btn-outline-danger" onclick="kickGuildMember(${guild.id}, ${m.id})">Kick</button>
                            </div>` : ''}
                        </div>`).join('')}
                    ${isMaster && guild.ungrouped_members.length ? `
                        <div class="member-row">
                            <select id="assignSelect_${g.id}" class="form-select form-select-sm bg-secondary text-white border-secondary flex-grow-1" style="max-width:160px">
                                <option value="">— Assigner —</option>
                                ${guild.ungrouped_members.map(m => `<option value="${m.id}">${m.name}</option>`).join('')}
                            </select>
                            <button class="btn btn-xs btn-outline-warning" onclick="assignMemberToGroup(${guild.id}, ${g.id}, '${g.id}')">Assigner</button>
                        </div>` : ''}
                </div>
            </div>`;
        });
    }

    // Membres sans groupe
    if (guild.ungrouped_members.length) {
        html += `<div class="craft-section-title mt-2">Sans groupe (${guild.ungrouped_members.length})</div>
            <div class="guild-group-card"><div class="guild-group-body">
                ${guild.ungrouped_members.map(m => `
                    <div class="member-row">
                        <span>${m.name}<span class="rank-badge">${rankLabel(m.rank)}</span></span>
                        ${isMaster ? `<button class="btn btn-xs btn-outline-danger" onclick="kickGuildMember(${guild.id}, ${m.id})">Kick</button>` : ''}
                    </div>`).join('')}
            </div></div>`;
    }

    // Demandes
    if (isMaster && guild.pending_requests.length) {
        html += `<div class="craft-section-title mt-2">Demandes (${guild.pending_requests.length})</div>`;
        guild.pending_requests.forEach(r => {
            html += `<div class="guild-group-card"><div class="guild-group-body">
                <div class="member-row">
                    <span>${r.name}</span>
                    <div class="d-flex gap-1">
                        <button class="btn btn-xs btn-success" onclick="acceptGuildRequest(${guild.id}, ${r.id})">Accepter</button>
                        <button class="btn btn-xs btn-outline-danger" onclick="refuseGuildRequest(${guild.id}, ${r.id})">Refuser</button>
                    </div>
                </div>
            </div></div>`;
        });
    }

    // Créer groupe (maire)
    if (isMaster) {
        html += `<div class="input-group input-group-sm mt-1">
            <input type="text" id="newGroupName" class="form-control bg-secondary text-white border-secondary" placeholder="Nouveau groupe...">
            <button class="btn btn-outline-warning" onclick="createGuildGroup(${guild.id})">Créer</button>
        </div>`;
    }

    html += '</div>';
    el.innerHTML = html;
}

function rankLabel(rank) {
    return { guild_master: 'Chef de guilde', group_leader: 'Chef de groupe', member: 'Membre' }[rank] || rank || 'Inconnu';
}

async function requestJoinGuild(guildId) {
    try {
        const data = await api(`guilds/${guildId}/requests`, { method: 'POST' });
        log(`Demande envoyée à la guilde. Statut : ${data.status}`);
        await refreshAll();
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function acceptGuildRequest(guildId, requestId) {
    try {
        await api(`guilds/${guildId}/requests/${requestId}/accept`, { method: 'POST' });
        log('Membre accepté dans la guilde.');
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function refuseGuildRequest(guildId, requestId) {
    try {
        await api(`guilds/${guildId}/requests/${requestId}/refuse`, { method: 'POST' });
        log('Demande refusée.');
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function createGuildGroup(guildId) {
    const name = document.getElementById('newGroupName')?.value?.trim();
    if (!name) { log('Entrez un nom de groupe.'); return; }
    try {
        await api(`guilds/${guildId}/groups`, { method: 'POST', body: JSON.stringify({ name }) });
        log(`Groupe "${name}" créé.`);
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function assignMemberToGroup(guildId, groupId, selectSuffix) {
    const sel = document.getElementById(`assignSelect_${selectSuffix}`);
    const memberId = sel?.value;
    if (!memberId) { log('Sélectionnez un membre.'); return; }
    try {
        await api(`guilds/${guildId}/groups/${groupId}/members`, { method: 'POST', body: JSON.stringify({ member_id: parseInt(memberId) }) });
        log('Membre assigné au groupe.');
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function removeMemberFromGroup(guildId, groupId, memberId) {
    try {
        await api(`guilds/${guildId}/groups/${groupId}/members/${memberId}`, { method: 'DELETE' });
        log('Membre retiré du groupe.');
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function setGroupLeader(guildId, groupId, memberId) {
    try {
        await api(`guilds/${guildId}/groups/${groupId}/members/${memberId}/leader`, { method: 'POST' });
        log('Chef de groupe défini.');
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

async function kickGuildMember(guildId, memberId) {
    try {
        await api(`guilds/${guildId}/members/${memberId}`, { method: 'DELETE' });
        log('Membre expulsé.');
        openGuildTab();
    } catch (e) {
        log(e.message);
    }
}

// Bouton rejoindre guilde dans le panneau mairie
function renderGuildJoinButton(building) {
    if (building.key !== 'town_hall' || !building.city_id) return '';

    // Recherche la guilde de la ville depuis les données connues
    // On expose guild_id via le building payload si la ville a une guilde
    if (!building.guild_id) return '';

    if (state.guild?.member?.guild_id === building.guild_id) {
        return `<div class="mt-2 text-success small">Vous êtes membre de la guilde de cette ville.</div>`;
    }
    if (state.guild?.pending_request?.guild_id === building.guild_id) {
        return `<div class="mt-2 text-warning small">Demande en attente...</div>`;
    }

    return `<button class="btn btn-sm btn-outline-info mt-2 w-100" onclick="requestJoinGuild(${building.guild_id})">Rejoindre la guilde</button>`;
}

// ============================================================
// RACE SELECTION
// ============================================================

let raceModal = null;

async function openRaceModal() {
    if (!raceModal) {
        raceModal = new bootstrap.Modal(document.getElementById('raceModal'));
    }

    const body = document.getElementById('raceCards');
    body.innerHTML = '<small>Chargement...</small>';
    raceModal.show();

    try {
        const data = await api('races');
        body.innerHTML = data.races.map(race => raceCardHtml(race)).join('');
    } catch (e) {
        body.innerHTML = `<div class="text-danger">${e.message}</div>`;
    }
}

function raceCardHtml(race) {
    const stats = race.base_stats;
    const traits = Object.keys(race.racial_traits || {}).map(k => traitLabel(k)).join(', ');
    return `
        <div class="race-card" onclick="selectRace('${race.key}', this)">
            <div class="race-card-name">${race.name}</div>
            <div class="race-card-desc">${race.description}</div>
            <div class="race-stats mt-2">
                ${Object.entries(stats).map(([k,v]) => `
                    <div class="race-stat-row">
                        <span>${statLabel(k)}</span>
                        <span class="race-stat-bar">
                            <span class="race-stat-fill" style="width:${Math.round(v/10*100)}%"></span>
                        </span>
                        <span>${v}</span>
                    </div>`).join('')}
            </div>
            <div class="mt-2 small text-muted">${traits}</div>
            <button class="btn btn-warning btn-sm mt-3 w-100" onclick="confirmRace('${race.key}')">Choisir ${race.name}</button>
        </div>`;
}

function statLabel(key) {
    return { force:'Force', agilite:'Agilité', endurance:'Endurance', intelligence:'Intelligence', charisme:'Charisme' }[key] || key;
}

function traitLabel(key) {
    return {
        adaptation: 'Adaptation (+10% XP stats)',
        leadership_naturel: 'Leadership naturel',
        affinite_nature: 'Affinité nature (+20% herbes)',
        sens_aiguises: 'Sens aiguisés (+détection)',
        memoire_ancienne: 'Mémoire ancienne (+XP professions)',
        peau_de_pierre: 'Peau de pierre (-1 dégât)',
        artisan_de_naissance: 'Artisan de naissance (+XP forge/mine)',
        instinct_des_profondeurs: 'Instinct des profondeurs (+minerais)',
        frappe_lourde: 'Frappe lourde (si Force ≥ 8)',
    }[key] || key;
}

async function confirmRace(raceKey) {
    try {
        await api('character/setup', { method: 'POST', body: JSON.stringify({ race_key: raceKey }) });
        log(`Race ${raceKey} sélectionnée !`);
        if (raceModal) raceModal.hide();
        await refreshAll();
        openStatsTab();
    } catch (e) {
        log(e.message);
    }
}

// ============================================================
// STATS TAB
// ============================================================

function openStatsTab() {
    activateMainTab('panel-stats');
    const el = document.getElementById('statsPanel');
    if (!el) return;

    if (state.needsSetup || !state.stats) {
        el.innerHTML = `
            <div class="row-item">
                <div>
                    <strong>Race non sélectionnée</strong><br>
                    <small class="text-muted">Sélectionnez une race pour initialiser vos statistiques.</small><br>
                    <button class="btn btn-warning btn-sm mt-2" onclick="openRaceModal()">Choisir une race</button>
                </div>
            </div>`;
        return;
    }

    const cs = state.computedStats;
    const r  = state.race;
    const total = cs?.total_points ?? 0;

    let html = `
        <div class="row-item">
            <div>
                <strong>${r?.name ?? 'Inconnu'}</strong>
                <small class="ms-2 text-muted">${r?.description ?? ''}</small>
                <br><small>Points totaux : <strong>${total} / 30</strong></small>
            </div>
        </div>
        <div class="row-item">
            <div class="w-100">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Statistique</span>
                    <span>Valeur &nbsp; XP &nbsp; Direction</span>
                </div>
                ${state.stats.map(s => statRowHtml(s)).join('')}
            </div>
        </div>
        <div class="row-item">
            <div class="small">
                <strong>Valeurs dérivées</strong><br>
                PV max : ${cs?.max_health ?? '?'}${(cs?.pv_loss_pct > 0) ? ` <span class="text-danger">(−${cs.pv_loss_pct}%)</span>` : ''} &nbsp;|&nbsp;
                Vitesse : ${cs?.speed_kmh ?? '?'} km/h &nbsp;|&nbsp;
                Poids max : ${cs?.carry_capacity ?? '?'} kg<br>
                Dégâts physiques : ${cs?.physical_damage ?? '?'} &nbsp;|&nbsp;
                Dégâts distance : ${cs?.ranged_damage ?? '?'} &nbsp;|&nbsp;
                Dégâts magie : ${cs?.magic_damage ?? '?'}<br>
                Discrétion : ${cs?.stealth ?? '?'} &nbsp;|&nbsp;
                Détection : ${cs?.detection ?? '?'}${cs?.detection_range_km ? ` (races spéciales à ${cs.detection_range_km} km)` : ''} &nbsp;|&nbsp;
                Bonus XP : +${cs?.xp_bonus_pct ?? '?'}%<br>
                Bonus taille groupe : +${cs?.group_size_bonus ?? '?'} membres
                ${cs?.damage_reduction ? `&nbsp;|&nbsp; Réduction dégâts : -${cs.damage_reduction}` : ''}
            </div>
        </div>`;

    html += saigneStatusHtml();
    html += lykhanStatusHtml();
    html += combatConfigHtml();
    el.innerHTML = html;
}

function statRowHtml(s) {
    const pct = Math.min(100, Math.round((s.xp / s.xp_needed) * 100));
    const dirBtns = ['up','hold','down'].map(d => {
        const icons = { up: '↑', hold: '=', down: '↓' };
        const active = s.direction === d ? 'btn-warning' : 'btn-outline-secondary';
        const disabled = (d === 'down' && s.value <= 2) ? 'disabled' : '';
        return `<button class="btn btn-xs ${active}" ${disabled} onclick="setStatDirection('${s.key}','${d}')">${icons[d]}</button>`;
    }).join('');

    return `
        <div class="stat-row">
            <span class="stat-name">${s.label}</span>
            <span class="stat-value">${s.value}</span>
            <div class="stat-xp-bar">
                <div class="stat-xp-fill" style="width:${pct}%"></div>
            </div>
            <span class="stat-xp-text">${s.xp}/${s.xp_needed}</span>
            <div class="stat-dirs">${dirBtns}</div>
        </div>`;
}

function combatConfigHtml() {
    const positions = ['avant_garde','centre','arriere_garde','eclaireur','convoi'];
    const postures  = ['offensive','equilibree','defensive'];
    return `
        <div class="row-item">
            <div class="w-100">
                <strong>Configuration de combat</strong>
                <div class="d-flex gap-2 mt-2 flex-wrap">
                    <div>
                        <label class="small text-muted d-block">Position</label>
                        <select id="combatPosition" class="form-select form-select-sm bg-secondary text-white border-secondary">
                            ${positions.map(p => `<option value="${p}">${p.replace('_',' ')}</option>`).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="small text-muted d-block">Posture</label>
                        <select id="combatPosture" class="form-select form-select-sm bg-secondary text-white border-secondary">
                            ${postures.map(p => `<option value="${p}">${p}</option>`).join('')}
                        </select>
                    </div>
                    <div class="align-self-end">
                        <button class="btn btn-sm btn-outline-warning" onclick="saveCombatConfig()">Sauvegarder</button>
                    </div>
                </div>
            </div>
        </div>`;
}

// ─── LYKHAN PANEL ────────────────────────────────────────────────────────────

function lykhanStatusHtml() {
    const l = state.lykhan;
    if (!l?.has_gene) return '';

    const typeLabels = { gris: 'Lykhan Gris', blanc: 'Lykhan Blanc', noir: 'Lykhan Noir' };
    const nightIcon  = l.is_night ? '🌙' : '☀️';

    let html = `<div class="row-item mt-2" style="background:#12100a;border-color:#3a3010"><div class="w-100">`;
    html += `<div class="d-flex align-items-center gap-2 mb-1"><strong>Lykhan</strong><span>${nightIcon}</span>`;
    if (l.is_night) html += `<span style="font-size:.72rem;color:#4a6fa5">Cycle nuit actif</span>`;
    html += `</div>`;

    if (!l.is_lykhan) {
        if (l.pending_choice) {
            html += `<div style="background:#1c1a0a;border:1px solid #8b6914;border-radius:5px;padding:8px;font-size:.82rem;color:#d8a040">
                Votre premier meurtre a éveillé quelque chose en vous.<br>
                <button class="btn btn-xs btn-warning mt-1" onclick="openLykhanChoiceModal()">Choisir votre nature</button>
            </div>`;
        } else {
            html += `<small style="color:#6a5a30">Gène latent — s'éveillera lors de votre premier meurtre.</small>`;
        }
    } else {
        const typeLabel = typeLabels[l.type] ?? l.type;
        const typeBg = { gris: '#2a2a2a', blanc: '#2a2a35', noir: '#0a0a10' }[l.type] ?? '#1a1a1a';
        const typeBorder = { gris: '#606060', blanc: '#8888aa', noir: '#303040' }[l.type] ?? '#444';

        html += `<div style="background:${typeBg};border:1px solid ${typeBorder};border-radius:5px;padding:8px;margin-bottom:6px">`;
        html += `<span style="font-weight:700;font-size:.9rem">${typeLabel}</span> `;

        if (l.is_transformed) {
            const bonus = l.bonus;
            html += `<span style="color:#c8a24a;font-size:.75rem;font-weight:700">◆ TRANSFORMÉ</span>
                <div style="font-size:.78rem;color:#c8a24a;margin-top:4px">+${bonus?.melee ?? 0}% attaque mélée &middot; +${bonus?.hp ?? 0}% PV</div>
                <button class="btn btn-xs btn-outline-secondary mt-1" onclick="lykhanAction('revert')">Revert</button>`;
        } else {
            html += `<button class="btn btn-xs btn-outline-warning mt-1" onclick="lykhanAction('transform')">Se transformer</button>`;
        }

        if (l.type === 'blanc' && l.blanc_hp_loss_pct > 0) {
            html += `<div style="margin-top:4px;font-size:.75rem;color:#7a7090">Perte PV max cumulée : <strong style="color:#e05050">−${l.blanc_hp_loss_pct}%</strong></div>`;
        }

        if (l.type === 'noir') {
            const killOk = l.killed_this_night;
            html += `<div style="margin-top:4px;font-size:.75rem;color:${killOk ? '#5a9a44' : '#aa3333'}">${killOk ? '✓ Chasse effectuée cette nuit' : '⚠ Pas de kill cette nuit'}</div>`;
            if (l.no_kill_streak > 0) {
                html += `<div style="font-size:.75rem;color:#8a4a4a">Nuits sans chasse : <strong>${l.no_kill_streak} / 3</strong></div>`;
            }
            if (l.day_debuff) {
                html += `<div style="font-size:.75rem;color:#cc4444">⚡ Débuff diurne −20% stats</div>`;
            }
        }

        if (l.type === 'gris' && l.is_night) {
            html += `<div style="margin-top:4px;font-size:.75rem;color:#6a6a6a">${l.is_transformed ? 'Transformation forcée cette nuit.' : 'Non forcé cette nuit (50% déterministe).'}</div>`;
        }

        html += `</div>`;
    }

    // Morsure reçue (visible dans stats aussi)
    if (l.morsure) {
        const m = l.morsure;
        const left = Math.max(0, new Date(m.resolves_at) - Date.now());
        const h = Math.floor(left / 3_600_000);
        const min = Math.floor((left % 3_600_000) / 60_000);
        html += `<div style="background:#1a0808;border:1px solid #8b1a1a;border-radius:5px;padding:8px;font-size:.78rem;color:#d06060">
            🩸 Mordu par <strong>${m.bitten_by}</strong><br>
            Résolution dans <strong>${h}h ${min}m</strong> — 80% mort · 20% éveil Lykhan
        </div>`;
    }

    html += '</div></div>';
    return html;
}

async function lykhanAction(action) {
    try {
        const data = await api(`special/lykhan/${action}`, { method: 'POST', body: '{}' });
        log(data.message ?? data.error ?? 'Action Lykhan effectuée.');
        state.lykhan = await api('special/lykhan/status');
        openStatsTab();
    } catch (e) {
        log(e.message);
    }
}

function openLykhanChoiceModal() {
    const modal = document.getElementById('lykhanChoiceModal');
    if (modal) {
        new bootstrap.Modal(modal).show();
        return;
    }

    const div = document.createElement('div');
    div.id = 'lykhanChoiceModal';
    div.className = 'modal fade';
    div.setAttribute('data-bs-backdrop', 'static');
    div.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">⚡ Éveil Lykhan</h5>
                </div>
                <div class="modal-body">
                    <p>Votre premier meurtre a éveillé quelque chose en vous.<br>
                    <strong>Comment vivez-vous ce geste ?</strong></p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-secondary" onclick="chooseLykhanType('gris')">
                            <strong>C'était nécessaire</strong> — Gris<br>
                            <small>Transformation partielle. La nuit peut vous forcer (50%). +10% attaque &amp; PV.</small>
                        </button>
                        <button class="btn btn-outline-light" onclick="chooseLykhanType('blanc')">
                            <strong>Je protégeais quelqu'un</strong> — Blanc<br>
                            <small>Transformation choisie, jamais forcée. +20% attaque &amp; PV. Coût : -3% PV max à chaque transformation.</small>
                        </button>
                        <button class="btn btn-outline-danger" onclick="chooseLykhanType('noir')">
                            <strong>J'ai aimé ça</strong> — Noir<br>
                            <small>Transformation forcée la nuit. +35% attaque, +25% PV. Vous devez chasser chaque nuit.</small>
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
    document.body.appendChild(div);
    new bootstrap.Modal(div).show();
}

async function chooseLykhanType(type) {
    try {
        const data = await api('special/lykhan/choose-type', { method: 'POST', body: JSON.stringify({ type }) });
        log(data.message ?? 'Type Lykhan choisi.');
        bootstrap.Modal.getInstance(document.getElementById('lykhanChoiceModal'))?.hide();
        state.lykhan = await api('special/lykhan/status');
        openStatsTab();
    } catch (e) {
        log(e.message);
    }
}

// ─── SAIGNÉ PANEL ────────────────────────────────────────────────────────────

function saigneStatusHtml() {
    const s = state.saigneStatus;
    if (!s) return '';

    let html = '<div class="row-item mt-2"><div class="w-100"><strong>Race spéciale</strong><br>';

    if (s.is_saigne) {
        const lossPct = s.pv_loss_pct ?? 0;
        const killedToday = s.killed_today;
        const warnClass = !killedToday ? 'text-danger' : 'text-success';
        const warnMsg   = killedToday
            ? '✓ Vous avez tué aujourd\'hui.'
            : '⚠ Vous n\'avez pas encore tué aujourd\'hui. Chaque nuit sans victime : -1% PV max permanent.';

        html += `
            <span class="badge bg-danger me-1">Saigné</span>
            <small class="${warnClass}">${warnMsg}</small><br>
            <small class="text-muted">Perte PV max permanente : <strong class="text-danger">${lossPct}%</strong></small>`;
    } else if (s.ritual) {
        const ritual = s.ritual;
        const phaseLabels = {
            grimoire: 'Phase 1 — Lecture du grimoire',
            pacte:    'Phase 2 — Pacte avec un Saigné',
            offrande: 'Phase 3 — Offrande (200 or chacun)',
            épreuve:  'Phase 4 — Épreuve des 48h en crypte',
            terminé:  'Terminé',
        };

        html += `<small class="text-warning">${phaseLabels[ritual.phase_label] ?? ritual.phase_label}</small><br>`;

        if (ritual.phase_label === 'grimoire') {
            html += `<button class="btn btn-xs btn-outline-warning mt-1" onclick="saigneAction('grimoire')">Lire le grimoire</button>`;
        } else if (ritual.phase_label === 'pacte') {
            if (!ritual.witness_id) {
                html += `
                    <div class="d-flex gap-1 mt-1">
                        <input id="witnessIdInput" type="number" class="form-control form-control-sm bg-secondary text-white border-secondary" placeholder="ID du témoin Saigné" style="max-width:160px">
                        <button class="btn btn-xs btn-outline-warning" onclick="saigneSetWitness()">Désigner</button>
                    </div>`;
            } else {
                html += `<small class="text-muted">En attente de la confirmation du témoin (id: ${ritual.witness_id}).</small>`;
                html += `<br><button class="btn btn-xs btn-outline-success mt-1" onclick="saigneAction('confirm-pacte')">Confirmer le pacte (si vous êtes le témoin)</button>`;
            }
        } else if (ritual.phase_label === 'offrande') {
            html += `<small>Sacrifiez 200 or pour avancer.</small><br>`;
            if (!ritual.cand_paid) {
                html += `<button class="btn btn-xs btn-outline-warning mt-1" onclick="saigneAction('pay-offering')">Payer 200 or (candidat)</button> `;
            }
            html += `<button class="btn btn-xs btn-outline-warning mt-1" onclick="saigneAction('witness-pay')">Payer 200 or (témoin)</button>`;
        } else if (ritual.phase_label === 'épreuve') {
            const pct = ritual.progress_pct ?? 0;
            const h   = Math.floor((ritual.seconds_left ?? 0) / 3600);
            const m   = Math.floor(((ritual.seconds_left ?? 0) % 3600) / 60);
            html += `
                <small>Restez dans la crypte (1 km). Temps restant : <strong>${h}h ${m}m</strong></small>
                <div class="stat-xp-bar mt-1"><div class="stat-xp-fill bg-danger" style="width:${pct}%"></div></div>
                <button class="btn btn-xs btn-outline-secondary mt-1" onclick="saigneZoneTick()">Signaler présence dans la crypte</button>`;
        }
    } else {
        html += `
            <small class="text-muted">Vous n'êtes pas Saigné. Le rituel est secret et long. Il faut un Saigné comme témoin.</small><br>
            <button class="btn btn-xs btn-outline-danger mt-1" onclick="saigneAction('begin')">Commencer le rituel</button>`;
    }

    html += '</div></div>';
    return html;
}

async function saigneAction(action) {
    try {
        const data = await api(`special/saigne/${action}`, { method: 'POST', body: '{}' });
        log(data.message ?? data.error ?? 'Action effectuée.');
        state.saigneStatus = await api('special/saigne/status');
        openStatsTab();
    } catch (e) {
        log(e.message);
    }
}

async function saigneSetWitness() {
    const witnessId = parseInt(document.getElementById('witnessIdInput')?.value);
    if (!witnessId) { log('Entrez l\'ID du témoin.'); return; }
    try {
        const data = await api('special/saigne/witness', { method: 'POST', body: JSON.stringify({ witness_id: witnessId }) });
        log(data.message ?? data.error ?? 'Témoin désigné.');
        state.saigneStatus = await api('special/saigne/status');
        openStatsTab();
    } catch (e) {
        log(e.message);
    }
}

async function saigneZoneTick() {
    try {
        const data = await api('special/saigne/zone-tick', { method: 'POST', body: JSON.stringify({ seconds: 30 }) });
        if (data.in_zone) {
            state.saigneStatus = await api('special/saigne/status');
            openStatsTab();
        } else {
            log('Vous n\'êtes pas dans la zone de crypte.');
        }
    } catch (e) {
        log(e.message);
    }
}

async function setStatDirection(statKey, direction) {
    try {
        const data = await api('stats/direction', { method: 'POST', body: JSON.stringify({ stat_key: statKey, direction }) });
        state.stats = data.stats;
        openStatsTab();
    } catch (e) {
        log(e.message);
    }
}

async function saveCombatConfig() {
    const position = document.getElementById('combatPosition')?.value;
    const posture  = document.getElementById('combatPosture')?.value;
    try {
        await api('stats/combat-config', { method: 'POST', body: JSON.stringify({ position, posture }) });
        log('Configuration de combat sauvegardée.');
    } catch (e) {
        log(e.message);
    }
}

// ── Onglet Militaire ──────────────────────────────────────────────────────

async function openMilitaryTab() {
    activateMainTab('panel-combat');
    const el = document.getElementById('militaryPanel');
    if (!el) return;
    el.innerHTML = '<div class="row-item"><small>Chargement...</small></div>';
    try {
        const [armyData, invData, prisonerData] = await Promise.all([
            fetchMyMilitary(),
            api('military/invitations'),
            api('military/prisoners'),
        ]);
        renderMilitaryPanel(el, armyData, invData, prisonerData);
    } catch (e) { el.innerHTML = `<div class="row-item"><small>${e.message}</small></div>`; }
}

async function fetchMyMilitary() {
    return {
        army:           state.military?.army           || null,
        group:          state.military?.group          || null,
        active_combat:  state.military?.active_combat  || null,
        recent_combats: state.military?.recent_combats || [],
    };
}

function renderMilitaryPanel(el, armyData, invData, prisonerData) {
    const army          = armyData.army;
    const group         = armyData.group;
    const activeCombat  = armyData.active_combat;
    const recentCombats = armyData.recent_combats || [];
    const invitations   = invData.invitations || [];
    const prisoner      = prisonerData;

    let html = '';

    // ── Combat en cours ──
    if (activeCombat) {
        const nextRound = activeCombat.next_round_at ? new Date(activeCombat.next_round_at) : null;
        const nextLabel = nextRound ? nextRound.toLocaleTimeString() : '?';
        const typeLabel = activeCombat.action_type === 'ambush' ? 'Embuscade' : activeCombat.action_type === 'intercept' ? 'Interception' : 'Combat';
        html += `<div class="row-item" style="border-left:3px solid #c04040;flex-direction:column;align-items:flex-start">
            <strong>⚔ ${typeLabel} en cours — Round ${activeCombat.round}</strong>
            <small>${activeCombat.attacker} vs ${activeCombat.defender}</small>
            <small style="color:var(--muted)">Prochain round : ${nextLabel}</small>
        </div>`;
    }

    // ── Combats récents (terminés) ──
    if (recentCombats.length > 0) {
        html += `<div class="row-item" style="flex-direction:column;align-items:flex-start;padding-bottom:2px">
            <strong style="font-size:.8rem;color:var(--muted)">📜 Historique des combats</strong>
        </div>`;
        recentCombats.forEach(c => {
            const typeLabel = c.type === 'ambush' ? 'Embuscade' : c.type === 'intercept' ? 'Interception' : 'Combat';
            const winnerLabel = c.winner === 'attacker' ? c.attacker : c.winner === 'defender' ? c.defender : 'Nul';
            const winColor = (c.winner === 'attacker' && c.attacker === group?.name) || (c.winner === 'defender' && c.defender === group?.name)
                ? '#6ab56a' : '#c04040';
            const roundsHtml = (c.rounds || []).map((r, i) =>
                `<div style="font-size:.7rem;padding:2px 0;border-bottom:1px solid #222">
                    Round ${i+1} : atq -${r.dmg_on_attacker ?? 0}HP / déf -${r.dmg_on_defender ?? 0}HP
                    ${r.note ? `<span style="color:#a89060"> — ${r.note}</span>` : ''}
                </div>`
            ).join('');
            const detailId = `cbt-detail-${c.id}`;
            html += `<div class="row-item" style="flex-direction:column;align-items:flex-start;font-size:.8rem">
                <div style="display:flex;justify-content:space-between;width:100%">
                    <span>${typeLabel} : <strong>${c.attacker}</strong> vs <strong>${c.defender}</strong></span>
                    <span style="color:${winColor};font-weight:bold">⚑ ${winnerLabel}</span>
                </div>
                <div style="margin-top:3px">
                    <button onclick="document.getElementById('${detailId}').classList.toggle('d-none')"
                        class="btn btn-xs" style="background:#1a1a1a;border:1px solid #333;color:#888;font-size:.7rem">
                        ${c.rounds?.length ?? 0} rounds ▾
                    </button>
                </div>
                <div id="${detailId}" class="d-none" style="width:100%;margin-top:4px">${roundsHtml}</div>
            </div>`;
        });
    }

    // ── Statut prisonnier ──
    if (prisoner.is_prisoner) {
        const sec = prisoner.prisoner_info?.seconds_left ?? 0;
        const h = Math.floor(sec/3600), m = Math.floor((sec%3600)/60);
        html += `<div class="row-item" style="border-left:3px solid #c04040">
            <div><strong>🔒 Vous êtes prisonnier</strong><br>
            <small>Capturé par : ${prisoner.prisoner_info?.captor_name}<br>Libération dans : ${h}h${m}m</small></div>
        </div>`;
    }

    // ── Mes prisonniers ──
    if (prisoner.my_prisoners?.length > 0) {
        html += `<div class="row-item"><strong>⛓ Mes prisonniers</strong></div>`;
        prisoner.my_prisoners.forEach(p => {
            const d = new Date(p.release_at);
            html += `<div class="row-item" style="font-size:.8rem">
                <div style="flex:1">${p.character_name} — libéré le ${d.toLocaleTimeString()}</div>
                <div style="display:flex;gap:4px">
                    ${!p.equipment_looted ? `<button onclick="lootPrisoner(${p.id})" class="btn btn-xs" style="background:#2a1a10;border:1px solid #8a4020;color:#c08060">Piller</button>` : '<span style="color:var(--muted);font-size:.7rem">Pillé</span>'}
                    <button onclick="releasePrisoner(${p.id})" class="btn btn-xs" style="background:#1a2a10;border:1px solid #3a6020;color:#8ac060">Libérer</button>
                </div>
            </div>`;
        });
    }

    // ── Invitations en attente ──
    if (invitations.length > 0) {
        html += `<div class="row-item"><strong>📨 Invitations militaires</strong></div>`;
        invitations.forEach(inv => {
            const typeLabel = inv.type === 'army' ? 'armée' : 'groupe';
            html += `<div class="row-item" style="font-size:.8rem">
                <div style="flex:1">Invitation à rejoindre une ${typeLabel} de ${inv.invited_by}</div>
                <div style="display:flex;gap:4px">
                    <button onclick="acceptMilInvitation(${inv.id})" class="btn btn-xs" style="background:#1a2a10;border:1px solid #3a6020;color:#8ac060">Accepter</button>
                    <button onclick="declineMilInvitation(${inv.id})" class="btn btn-xs" style="background:#2a1a10;border:1px solid #602020;color:#c06060">Refuser</button>
                </div>
            </div>`;
        });
    }

    // ── Mon armée ──
    if (army) {
        html += renderArmySection(army);
    } else {
        html += `<div class="row-item">
            <div style="flex:1"><strong>⚔ Armée</strong><br><small style="color:var(--muted)">Aucune armée.</small></div>
            <button onclick="promptCreateArmy()" class="btn btn-sm btn-warning">Créer une armée</button>
        </div>`;
    }

    // ── Mon groupe ──
    if (group) {
        html += renderGroupSection(group);
    } else {
        html += `<div class="row-item">
            <div style="flex:1"><strong>🛡 Groupe</strong><br><small style="color:var(--muted)">Aucun groupe.</small></div>
            <button onclick="promptCreateGroup()" class="btn btn-sm btn-outline-light">Créer un groupe</button>
        </div>`;
    }

    // ── Groupes ennemis proches (depuis state) ──
    html += renderNearbyEnemyGroups(group);

    el.innerHTML = html || '<div class="row-item"><small style="color:var(--muted)">Aucune activité militaire.</small></div>';
}

function renderArmySection(army) {
    const rankLabel = { general: '⭐ Général', officer: '🎖 Officier', soldier: '⚔ Soldat' }[army.rank] || army.rank;
    let html = `<div class="row-item" style="flex-direction:column;align-items:flex-start">
        <div style="display:flex;justify-content:space-between;width:100%">
            <strong>⚔ ${army.name}</strong>
            <span style="font-size:.75rem;color:#a89060">${rankLabel}</span>
        </div>
        <div style="font-size:.75rem;color:var(--muted);margin-top:4px">${army.members?.length ?? 0} membre(s)</div>
        <div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:6px">`;

    if (army.rank === 'general' || army.rank === 'officer') {
        html += `<button onclick="promptInviteToArmy(${army.id})" class="btn btn-xs btn-outline-light">+ Inviter</button>`;
    }
    if (army.rank === 'general') {
        html += `<button onclick="promptPromote(${army.id})" class="btn btn-xs" style="background:#1a1a2a;border:1px solid #445;color:#aab">Promouvoir officier</button>
                 <button onclick="promptTransferCommand(${army.id})" class="btn btn-xs" style="background:#2a1a10;border:1px solid #843;color:#ca8">Transférer commandement</button>`;
    }
    html += `<button onclick="leaveArmy(${army.id})" class="btn btn-xs" style="background:#2a1010;border:1px solid #602020;color:#c06060">Quitter</button>`;
    html += `</div></div>`;
    return html;
}

function renderGroupSection(group) {
    let html = `<div class="row-item" style="flex-direction:column;align-items:flex-start">
        <div style="display:flex;justify-content:space-between;width:100%">
            <strong>🛡 ${group.name}</strong>
            <span style="font-size:.75rem;color:#a89060">${group.is_leader ? '👑 Chef' : '⚔ Membre'}</span>
        </div>
        <div style="font-size:.75rem;color:var(--muted);margin-top:2px">${group.members?.length ?? 0} membre(s)</div>`;

    if (group.is_leader) {
        html += `<div style="display:flex;gap:4px;margin-top:6px;flex-wrap:wrap">
            <button onclick="promptInviteToGroup(${group.id})" class="btn btn-xs btn-outline-light">+ Inviter</button>
        </div>`;
    } else {
        const followLabel = group.follow ? '🔗 Suivre chef (ON)' : '🔗 Suivre chef (OFF)';
        html += `<div style="margin-top:6px;display:flex;gap:4px">
            <button onclick="toggleFollow(${group.id})" class="btn btn-xs ${group.follow?'btn-warning':'btn-outline-light'}">${followLabel}</button>
        </div>`;
    }

    if (group.members?.length > 0) {
        html += `<div style="margin-top:6px;font-size:.75rem;width:100%">`;
        group.members.forEach(m => {
            html += `<div style="display:flex;justify-content:space-between;padding:2px 0;border-bottom:1px solid #1a1a1a">
                <span>${m.character_name}</span>
                <span style="color:var(--muted)">${m.follow_leader ? '🔗' : ''}</span>
            </div>`;
        });
        html += '</div>';
    }

    html += `<div style="margin-top:6px">
        <button onclick="leaveGroup(${group.id})" class="btn btn-xs" style="background:#2a1010;border:1px solid #602020;color:#c06060">Quitter le groupe</button>
    </div></div>`;
    return html;
}

function renderNearbyEnemyGroups(myGroup) {
    const nearbyGroups = state.nearbyMilitaryGroups || [];
    if (!nearbyGroups.length) return '';

    let html = `<div class="row-item"><strong>👁 Groupes proches</strong></div>`;
    nearbyGroups.forEach(g => {
        html += `<div class="row-item" style="font-size:.8rem">
            <div style="flex:1">${g.name} (${g.member_count} membres) — ${g.army_name || 'indépendant'}</div>
            <div style="display:flex;gap:4px">
                <button onclick="observeGroup(${g.id})" class="btn btn-xs btn-outline-light">Observer</button>
                ${myGroup ? `
                <button onclick="engageGroup(${g.id})" class="btn btn-xs" style="background:#2a1010;border:1px solid #802020;color:#e06060">Engager</button>
                <button onclick="ambushGroup(${g.id})" class="btn btn-xs" style="background:#1a1520;border:1px solid #604080;color:#a080c0">Embuscade</button>
                <button onclick="interceptGroup(${g.id})" class="btn btn-xs" style="background:#101a2a;border:1px solid #204080;color:#6090e0">Intercepter</button>` : ''}
            </div>
        </div>`;
    });
    return html;
}

// ── Actions militaires ──────────────────────────────────────────────────

async function promptCreateArmy() {
    const name = prompt('Nom de votre armée :');
    if (!name?.trim()) return;
    try {
        const data = await api('armies', { method: 'POST', body: JSON.stringify({ name }) });
        if (state.military) state.military.army = data.army;
        log(`Armée "${data.army?.name}" créée.`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function promptCreateGroup() {
    const name = prompt('Nom de votre groupe militaire :');
    if (!name?.trim()) return;
    try {
        const data = await api('military-groups', { method: 'POST', body: JSON.stringify({ name }) });
        if (state.military) state.military.group = data.group;
        log(`Groupe "${data.group?.name}" créé.`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function promptInviteToArmy(armyId) {
    const name = prompt('Nom du personnage à inviter dans l\'armée :');
    if (!name?.trim()) return;
    try {
        await api(`armies/${armyId}/invite`, { method: 'POST', body: JSON.stringify({ character_name: name }) });
        log(`Invitation envoyée à ${name}.`);
    } catch (e) { log(e.message); }
}

async function promptInviteToGroup(groupId) {
    const name = prompt('Nom du personnage à inviter dans le groupe :');
    if (!name?.trim()) return;
    try {
        await api(`military-groups/${groupId}/invite`, { method: 'POST', body: JSON.stringify({ character_name: name }) });
        log(`Invitation envoyée à ${name}.`);
    } catch (e) { log(e.message); }
}

async function promptPromote(armyId) {
    const name = prompt('Nom du soldat à promouvoir officier :');
    if (!name?.trim()) return;
    try {
        await api(`armies/${armyId}/promote`, { method: 'POST', body: JSON.stringify({ character_name: name }) });
        log(`${name} promu officier.`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function promptTransferCommand(armyId) {
    const name = prompt('Nom du personnage à qui transférer le commandement :');
    if (!name?.trim()) return;
    try {
        await api(`armies/${armyId}/transfer-command`, { method: 'POST', body: JSON.stringify({ character_name: name }) });
        log(`Commandement transféré à ${name}.`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function leaveArmy(armyId) {
    if (!confirm('Quitter l\'armée ?')) return;
    try {
        await api(`armies/${armyId}/leave`, { method: 'POST' });
        log('Vous avez quitté l\'armée.');
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function leaveGroup(groupId) {
    if (!confirm('Quitter le groupe ?')) return;
    try {
        await api(`military-groups/${groupId}/leave`, { method: 'POST' });
        log('Vous avez quitté le groupe.');
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function toggleFollow(groupId) {
    try {
        const data = await api(`military-groups/${groupId}/follow`, { method: 'POST' });
        log(data.following ? 'Vous suivez maintenant le chef.' : 'Vous ne suivez plus le chef.');
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function acceptMilInvitation(id) {
    try {
        await api(`military/invitations/${id}/accept`, { method: 'POST' });
        log('Invitation acceptée.');
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function declineMilInvitation(id) {
    try {
        await api(`military/invitations/${id}/decline`, { method: 'POST' });
        log('Invitation refusée.');
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function observeGroup(groupId) {
    try {
        const data = await api(`military/observe/${groupId}`);
        const o = data.observation;
        const msg = `${o.name} (${o.army_name || 'indépendant'}) — Chef: ${o.leader_name} — ${o.member_count} membres — Puissance: ${o.total_power} — HP: ${o.total_hp}`;
        log(`[Observation] ${msg}`);
    } catch (e) { log(e.message); }
}

async function engageGroup(groupId) {
    if (!confirm('Engager le combat ? Le premier round sera résolu dans 1 heure.')) return;
    try {
        const data = await api(`military/engage/${groupId}`, { method: 'POST' });
        const r = data.result;
        log(`[Combat] ${r.message}`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function ambushGroup(groupId) {
    if (!confirm('Lancer une embuscade ? Le premier round sera résolu dans 1 heure.')) return;
    try {
        const data = await api(`military/ambush/${groupId}`, { method: 'POST' });
        const r = data.result;
        log(`[Embuscade] ${r.message}`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function interceptGroup(groupId) {
    if (!confirm('Intercepter ce groupe ? +25% de puissance au premier round.')) return;
    try {
        const data = await api(`military/intercept/${groupId}`, { method: 'POST' });
        const r = data.result;
        log(`[Interception] ${r.message}`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function releasePrisoner(prisonerId) {
    try {
        await api(`military/prisoners/${prisonerId}/release`, { method: 'POST' });
        log('Prisonnier libéré.');
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

async function lootPrisoner(prisonerId) {
    if (!confirm('Piller l\'équipement du prisonnier ?')) return;
    try {
        const data = await api(`military/prisoners/${prisonerId}/loot`, { method: 'POST' });
        log(`Pillé : ${data.looted?.join(', ') || 'rien'}.`);
        openMilitaryTab();
    } catch (e) { log(e.message); }
}

// Re-render du bon onglet quand on switch (sans re-fetcher l'état)
document.querySelectorAll('#gameTabs button[data-bs-toggle="tab"]').forEach(btn => {
    btn.addEventListener('shown.bs.tab', () => renderActiveTab());
});

setInterval(draw, 250);
setInterval(refreshMovement, 10000);
refreshAll();
