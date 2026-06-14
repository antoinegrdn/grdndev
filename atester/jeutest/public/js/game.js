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
    if (data.mining_result) {
        const signature = `${data.mining_result.resource_type}:${data.mining_result.quantity}:${data.mining_result.quality}:${data.mining_result.reserve_remaining}`;
        if (signature !== state.lastMiningResult) {
            state.lastMiningResult = signature;
            log(`Minage termine: ${data.mining_result.item} x${data.mining_result.quantity} Q${data.mining_result.quality}`);
        }
    }
    if (data.gathering_result) {
        const signature = `${data.gathering_result.resource_type}:${data.gathering_result.quantity}:${data.gathering_result.quality}`;
        if (signature !== state.lastGatheringResult) {
            state.lastGatheringResult = signature;
            log(`Recolte terminee: ${data.gathering_result.item} x${data.gathering_result.quantity} Q${data.gathering_result.quality}`);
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

    const player = worldToScreen(pos.x, pos.y, originX, originY, size);
    ctx.save();
    ctx.fillStyle = '#e11d48';
    ctx.strokeStyle = '#fff7ed';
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
        if (!remaining) refreshAll();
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

function renderPanels(data) {
    const c = data.character;
    document.getElementById('health').textContent = c.health;
    document.getElementById('endurance').textContent = c.endurance;
    document.getElementById('hunger').textContent = c.hunger;
    document.getElementById('weight').textContent = `${c.carry_weight}/${c.carry_capacity}`;

    renderList('inventory', data.inventory, row => `
        <div><strong>${row.item} Q${row.quality} x${row.quantity}</strong><br><small>${row.type}${row.durability !== null ? ` - dur. ${row.durability}` : ''}</small></div>
    `);

    renderProfessionTree(data.skills, data.recipes, state.professionTree);

    const selectedKeys = new Set(state.professionSelection.selected || []);
    const craftRecipes = data.recipes.filter(r => r.type === 'craft' && (!r.profession_key || selectedKeys.has(r.profession_key)));
    renderList('crafts', craftRecipes, row => recipeHtml(row, 'craft'));

    const buildRecipes = data.recipes.filter(r => r.type === 'building');
    renderBuildMenu(buildRecipes);

    const nearby = state.nearbyBuildings.length
        ? state.nearbyBuildings.map(building => `<div class="row-item"><div><strong>${building.name} proche</strong><br><small>${building.distance_m}m - recettes/fonctions disponibles</small></div></div>`).join('')
        : '<div class="row-item"><div><strong>Aucun batiment proche</strong><br><small>Rayon d interaction: 500m.</small></div></div>';
    document.getElementById('city').innerHTML = (c.city
        ? `<div class="row-item"><div><strong>${c.city.name}</strong><br><small>${c.city.level} - taxes ${c.city.tax_rate}%</small></div></div>`
        : '<div class="row-item"><div><strong>Aucune ville</strong><br><small>Construisez une mairie pour fonder un camp.</small></div></div>') + nearby;
}

function renderBuildMenu(recipes) {
    document.getElementById('builds').innerHTML = `
        <section class="build-category">
            <div class="build-category-title">Claim</div>
            <div class="build-card">
                <span class="build-icon">CL</span>
                <div><strong>Poser un claim</strong><small>Niveau 1 - 5x5 - un claim par joueur pour l instant</small></div>
                <button class="btn btn-sm btn-warning" onclick="selectClaimPlan()">Placer</button>
            </div>
        </section>
    `;
}

function buildCardHtml(recipe) {
    const ingredients = recipe.ingredients.map(i => `${i.item} x${i.quantity}`).join(', ');
    const size = buildingSizes[recipe.result] || { width: 1, height: 1 };
    return `
        <div class="build-card">
            <span class="build-icon">${buildingIcons[recipe.result] || 'B'}</span>
            <div><strong>${recipe.name}</strong><small>${size.width}x${size.height} - ${ingredients} - ${recipe.seconds}s - niv. ${recipe.required_level}</small></div>
            <button class="btn btn-sm btn-warning" onclick="selectBuildPlan('${recipe.key}')">Placer</button>
        </div>
    `;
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
            refreshAll();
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
    const node = state.miningAction.node;
    panel.classList.remove('d-none');
    document.getElementById('miningTarget').textContent = node ? `Minage: ${node.profile}` : 'Minage';
    document.getElementById('miningTimer').textContent = formatDuration(remaining);
    document.getElementById('miningProgress').style.width = `${progress}%`;
    document.getElementById('miningDetails').textContent = node
        ? `Gisement Q${node.quality} - reserve ${node.reserve_remaining}/${node.reserve_total}`
        : 'Action en cours';

    if (remaining === 0) {
        refreshAll();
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
                <div class="placement-hint">Metiers selectionnes: <strong id="professionPickCount">${state.professionDraft.size}</strong> / ${state.professionSelection.max}</div>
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
                <span class="detail-kicker">Choix des metiers</span>
                <strong>Selectionnez 3 metiers principaux</strong>
                <small>Seuls ces metiers pourront progresser et debloquer leurs recettes.</small>
                <button class="btn btn-sm btn-warning mt-3" onclick="validateProfessionSelection()">Valider mes metiers</button>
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
    } else if (state.professionDraft.size < state.professionSelection.max) {
        state.professionDraft.add(key);
    } else {
        log('Maximum 3 metiers.');
    }
    renderProfessionTree([], state.recipes, state.professionTree);
}

async function validateProfessionSelection() {
    if (state.professionDraft.size !== state.professionSelection.max) {
        log('Selectionnez exactement 3 metiers.');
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
    const payload = encodeURIComponent(JSON.stringify({ category: category.name, profession, skill, recipes: recipeMap.get(profession.key) || [] }));

    return `
        <button class="profession-node ${locked ? 'locked' : ''}" data-profession="${payload}" onclick="selectProfession(this)">
            <span class="profession-node-icon">${profession.sigil}</span>
            <span class="profession-node-main">
                <span class="profession-node-title">${profession.name}</span>
                <span class="profession-node-meta">Niv. ${skill.level} - ${skill.xp}/${skill.next_level_xp} XP</span>
                <span class="profession-xp"><span style="width:${progress}%"></span></span>
            </span>
            <span class="profession-node-unlocks">${unlockedCount}/${(profession.unlocks || []).length}</span>
        </button>
    `;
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
        ${profession.prerequisite ? `<div class="condition-box">Condition: ${profession.prerequisite}</div>` : ''}
        <div class="detail-section">
            <strong>Bonus actuels</strong>
            ${bonuses.map(bonus => `<small>${bonus}</small>`).join('')}
        </div>
        <div class="detail-section">
            <strong>Role economique</strong>
            <small>${profession.economic_role || 'Contribue a l economie locale.'}</small>
        </div>
        <div class="detail-section">
            <strong>Debloque</strong>
            ${unlocked.length ? unlocked.map(unlock => `<span class="unlock-pill unlocked">${unlock.label}</span>`).join('') : '<small>Aucun deblocage actif.</small>'}
        </div>
        <div class="detail-section">
            <strong>Prochain niveau</strong>
            ${nextUnlock ? `<span class="unlock-pill locked">Niv. ${nextUnlock.level} - ${nextUnlock.label}</span>` : '<small>Tous les jalons visibles sont debloques.</small>'}
        </div>
        <div class="detail-section">
            <strong>Branches</strong>
            <div class="branch-list">${(profession.branches || []).map(branch => `<span>${branch}</span>`).join('')}</div>
        </div>
        <div class="detail-section">
            <strong>Specialisations</strong>
            <div class="specialization-grid">${(profession.specializations || []).map(spec => `<span>${spec.name || spec}<small>Niv. ${spec.required_level || 20}</small></span>`).join('')}</div>
        </div>
        <div class="detail-section">
            <strong>Crafts lies</strong>
            ${recipes.length ? recipes.slice(0, 8).map(recipe => `<small>${recipe.name} - niv. ${recipe.required_level}</small>`).join('') : '<small>Aucun craft direct pour le moment.</small>'}
        </div>
    `;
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
    const ingredients = recipe.ingredients.map(i => `${i.item} x${i.quantity}`).join(', ');
    const reasons = [];
    if (!recipe.profession_selected) reasons.push('metier non selectionne');
    if (!recipe.level_available) reasons.push(`niveau ${recipe.required_level} requis`);
    if (recipe.station_key && !recipe.station_available) reasons.push(`${recipe.station_key} proche requis`);
    if (!recipe.ingredients_available) reasons.push('ressources manquantes');
    const station = recipe.station_key ? ` - ${recipe.station_available ? 'batiment proche' : `requiert ${recipe.station_key} proche`}` : '';
    const disabled = reasons.length ? 'disabled' : '';
    const button = action === 'craft'
        ? `<button class="btn btn-sm btn-warning" ${disabled} onclick="craft('${recipe.key}')">Craft</button>`
        : `<button class="btn btn-sm btn-warning" onclick="build('${recipe.key}')">Build</button>`;
    return `<div><strong>${recipe.name}</strong><br><small>${recipe.profession || 'General'} - ${ingredients} - ${recipe.seconds}s - niv. ${recipe.required_level}${station}${reasons.length ? ` - bloque: ${reasons.join(', ')}` : ''}</small></div>${button}`;
}

canvas.addEventListener('click', async event => {
    const { x, y } = eventToTile(event);

    if (state.buildPlan) {
        await placeBuildPlan(x, y);
        return;
    }

    const building = buildingAt(x, y);
    if (building) {
        await selectBuilding(building);
        return;
    }

    const claim = claimAt(x, y);
    if (claim) {
        await selectClaim(claim);
        return;
    }

    if (state.claimPlan) {
        await placeClaim(x, y);
        return;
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
    const tile = state.tiles.get(`${state.hoverTile.x}:${state.hoverTile.y}`);
    canvas.style.cursor = tileIsBlocked(state.hoverTile.x, state.hoverTile.y, tile) ? 'not-allowed' : (state.buildPlan ? 'crosshair' : 'default');
    if (state.buildPlan) draw();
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

canvas.addEventListener('contextmenu', event => event.preventDefault());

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

    document.getElementById('tileInfo').innerHTML = `${x},${y} - ${terrain.biome_label || terrain.terrain} - Q${terrain.quality}${resourcePanel}`;
}

function renderMovementPanel() {
    const panel = document.getElementById('movementPanel');
    const destination = document.getElementById('movementDestination');
    const status = document.getElementById('movementStatus');
    const button = document.getElementById('moveButton');
    const runButton = document.getElementById('runButton');

    if (!panel || !destination || !status || !button) return;

    if (!state.selected) {
        panel.classList.add('d-none');
        if (runButton) runButton.classList.add('d-none');
        return;
    }

    panel.classList.remove('d-none');
    if (runButton) runButton.classList.toggle('d-none', !state.movement);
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

    if (!tile.resources?.length) {
        return '<div class="mt-2"><strong>Ressources disponibles ici :</strong><br><small>Aucune ressource exploitable sur cette couleur.</small></div>';
    }

    const buttons = tile.resources.map(resource => {
        const quality = resource.quality ? ` Q${resource.quality}` : '';

        return `<button class="btn btn-sm btn-outline-warning ms-1 mt-1" onclick="gather('${resource.key}')">${resourceActionLabel(resource.key)}${quality}</button>`;
    }).join('');

    return `<div class="mt-2"><strong>Ressources disponibles ici :</strong><br>${buttons}</div>`;
}

function resourceActionLabel(key) {
    return {
        wood: 'Couper bois',
        branches: 'Ramasser branches',
        sand: 'Recolter sable',
        clay: 'Extraire argile',
        plant_fibers: 'Recolter fibres',
        stone: 'Ramasser pierres',
        copper: 'Miner minerais',
        iron: 'Miner minerais',
    }[key] || `Recolter ${key}`;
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

async function mineSelected() {
    if (!state.selected) return;
    try {
        const data = await api('mine', { method: 'POST', body: JSON.stringify(state.selected) });
        state.miningAction = data.mining_action;
        log('Minage lance pour 60 secondes.');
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
        log(`Craft: ${data.result.item} x${data.result.quantity} Q${data.result.quality}`);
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
    const panel = document.getElementById('claimPanel');
    panel.classList.remove('d-none');
    document.getElementById('claimName').textContent = claim.name;
    document.getElementById('claimMeta').textContent = `Niveau ${claim.level} - ${claim.width_tiles}x${claim.height_tiles} - ${claim.owner}`;
    document.getElementById('claimCapacityBar').style.width = `${Math.min(100, (claim.used_area / Math.max(1, claim.capacity)) * 100)}%`;
    document.getElementById('claimBuildings').innerHTML = claim.buildings.length
        ? claim.buildings.map(building => `<div class="claim-building-card">${building.name}<br><small>N${building.level}</small></div>`).join('')
        : '<small>Aucun batiment construit.</small>';
    renderClaimBuildList(claim);
}

function renderClaimBuildList(claim) {
    const recipes = state.recipes.filter(recipe => recipe.type === 'building');
    document.getElementById('claimBuildList').innerHTML = recipes.map(recipe => {
        const ingredients = recipe.ingredients.map(i => `${i.item} x${i.quantity}`).join(', ');
        const size = buildingSizes[recipe.result] || { width: 1, height: 1 };
        return `
            <div class="row-item">
                <div><strong>${recipe.name}</strong><br><small>${size.width}x${size.height} - ${ingredients}</small></div>
                <button class="btn btn-sm btn-warning" onclick="buildInClaim(${claim.id}, '${recipe.key}')">Construire</button>
            </div>
        `;
    }).join('');
}

function toggleClaimBuildList() {
    document.getElementById('claimBuildList')?.classList.toggle('d-none');
}

function closeClaimPanel() {
    document.getElementById('claimPanel')?.classList.add('d-none');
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
    const panel = document.getElementById('buildingPanel');
    const building = data.building;
    panel.classList.remove('d-none');
    document.getElementById('buildingName').textContent = building.name;
    document.getElementById('buildingMeta').textContent = `${building.owned ? 'Votre batiment' : 'Autre proprietaire'} - Q${building.quality} - dur. ${building.durability} - stockage ${building.used_slots}/${building.storage_slots}`;
    document.getElementById('buildingActions').innerHTML = `
        <button class="btn btn-sm btn-warning" onclick="openBuildingStorage()">Ouvrir</button>
        <button class="btn btn-sm btn-outline-light" disabled>Deplacer plus tard</button>
        <button class="btn btn-sm btn-outline-danger" disabled>Detruire plus tard</button>
    `;
    renderBuildingStorage(building, data.storage, data.inventory);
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
            <span><strong>${stack.item}</strong><small>x${stack.quantity} - Q${stack.quality}${stack.durability !== null ? ` - dur. ${stack.durability}` : ''}</small></span>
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
    document.getElementById('buildingPanel').classList.add('d-none');
    state.selectedBuilding = null;
    draw();
}

setInterval(draw, 250);
setInterval(refreshAll, 10000);
refreshAll();
