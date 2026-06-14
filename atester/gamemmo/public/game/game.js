// ══════════════════════════════════════════════════════
// CONFIG
// ══════════════════════════════════════════════════════
const API_BASE = '/api';
const POLL_MS     = 2500;
const MAP_POLL_MS = 5000;

// Monde 30km × 30km (1 unité = 1 mètre)
const WORLD_W    = 30000;
const WORLD_H    = 30000;
const CHUNK_SIZE = 2000;          // 2 km par chunk (moins de chunks à générer)
const CHUNK_PX   = 64;            // résolution du chunk (pixels)
const NUM_CHUNKS = WORLD_W / CHUNK_SIZE; // 15 × 15 = 225 chunks

const RESOURCE_ICONS  = { wood: '🪵', stone: '🪨', food: '🌾' };
const RESOURCE_COLORS = { wood: '#8B4513', stone: '#b0b0b0', food: '#e6c030' };
const BUILDING_COLORS = {
  camp: '#c8a96e', house: '#d4875a', warehouse: '#7a9bc4',
  wall: '#aaa',    workshop: '#c97d4e',
};

// ══════════════════════════════════════════════════════
// NOISE (value noise FBM — identique côté PHP/seeder)
// ══════════════════════════════════════════════════════
function hash(x, y) {
  let h = ((x * 374761393 + y * 668265263) | 0) >>> 0;
  h = ((h ^ (h >>> 13)) * 1274126177) >>> 0;
  h = (h ^ (h >>> 16)) >>> 0;
  return h / 4294967296;
}
function lerp(a, b, t) { return a + (b - a) * t; }
function smoothstep(t)  { return t * t * (3 - 2 * t); }

function valueNoise(x, y) {
  const ix = Math.floor(x), iy = Math.floor(y);
  const fx = smoothstep(x - ix), fy = smoothstep(y - iy);
  return lerp(
    lerp(hash(ix, iy),   hash(ix+1, iy),   fx),
    lerp(hash(ix, iy+1), hash(ix+1, iy+1), fx),
    fy
  );
}

function fbm(x, y, octaves = 5) {
  let v = 0, a = 0.5, f = 1, max = 0;
  for (let i = 0; i < octaves; i++) {
    v += valueNoise(x * f, y * f) * a;
    max += a; a *= 0.5; f *= 2.1;
  }
  return v / max;
}

function lerpColor(a, b, t) {
  return [
    Math.round(a[0] + (b[0]-a[0]) * t),
    Math.round(a[1] + (b[1]-a[1]) * t),
    Math.round(a[2] + (b[2]-a[2]) * t),
  ];
}

function getTerrainColor(nx, ny) {
  const border = 0.07;
  const dist   = Math.min(nx, ny, 1-nx, 1-ny);
  const e      = fbm(nx * 6, ny * 6, 4);            // 4 octaves (était 6)
  const m      = fbm(nx * 4 + 5.3, ny * 4 + 9.1, 3); // 3 octaves (était 4)
  const detail = fbm(nx * 16 + 3, ny * 16 + 7, 2) * 0.10;
  const ae     = e * (dist < border ? dist / border : 1);

  // Eau profonde
  if (ae < 0.20) {
    const t = ae / 0.20;
    return lerpColor([15, 40, 80], [35, 80, 140], t);
  }
  // Eau côtière
  if (ae < 0.28) {
    const t = (ae - 0.20) / 0.08;
    return lerpColor([35, 80, 140], [60, 120, 180], t);
  }
  // Plage / rive
  if (ae < 0.33) {
    const t = (ae - 0.28) / 0.05;
    return lerpColor([190, 175, 110], [215, 200, 135], t + detail);
  }
  // Neige / pic enneigé
  if (ae > 0.88) {
    return lerpColor([210, 215, 230], [240, 245, 255], (ae - 0.88) / 0.12 + detail);
  }
  // Roche de montagne
  if (ae > 0.75) {
    const t = (ae - 0.75) / 0.13;
    return lerpColor([105, 95, 80], [175, 170, 165], t + detail);
  }
  // Hauts plateaux
  if (ae > 0.62) {
    const t = (ae - 0.62) / 0.13;
    return lerpColor([115, 100, 70], [125, 108, 82], t + detail * 0.5);
  }

  // Zone habitable : biome dépend de la moisture
  if (m > 0.65) {
    // Forêt dense
    const d = detail * 60;
    return [25 + d|0, 72 + d|0, 22 + (d/2)|0];
  }
  if (m > 0.45) {
    // Forêt
    const d = detail * 50;
    return [48 + d|0, 105 + d|0, 42 + (d/2)|0];
  }
  if (m > 0.28) {
    // Plaine herbeuse
    const d = detail * 40;
    return [115 + d|0, 152 + d|0, 65 + (d/2)|0];
  }
  // Savane / terre sèche
  const d = detail * 35;
  return [160 + d|0, 148 + d|0, 72 + d|0];
}

// ══════════════════════════════════════════════════════
// CHUNK CACHE (génération lazy, 2 chunks/frame max)
// ══════════════════════════════════════════════════════
const chunkCache = new Map();
const chunkQueue = [];  // file d'attente de génération

function requestChunk(cx, cy) {
  const key = `${cx},${cy}`;
  if (chunkCache.has(key)) return chunkCache.get(key);
  // Mettre en file si pas déjà dedans
  if (!chunkQueue.some(c => c[0] === cx && c[1] === cy)) {
    chunkQueue.push([cx, cy]);
  }
  return null; // placeholder : l'appelant dessine une couleur de base
}

function generateChunk(cx, cy) {
  const key = `${cx},${cy}`;
  if (chunkCache.has(key)) return;

  const off = document.createElement('canvas');
  off.width = off.height = CHUNK_PX;
  const oc  = off.getContext('2d');
  const img = oc.createImageData(CHUNK_PX, CHUNK_PX);
  const d   = img.data;
  const step = CHUNK_SIZE / CHUNK_PX;

  for (let py = 0; py < CHUNK_PX; py++) {
    for (let px = 0; px < CHUNK_PX; px++) {
      const nx = (cx * CHUNK_SIZE + px * step) / WORLD_W;
      const ny = (cy * CHUNK_SIZE + py * step) / WORLD_H;
      const [r, g, b] = getTerrainColor(nx, ny);
      const i = (py * CHUNK_PX + px) * 4;
      d[i] = r; d[i+1] = g; d[i+2] = b; d[i+3] = 255;
    }
  }

  oc.putImageData(img, 0, 0);
  chunkCache.set(key, off);
}

// Appelé dans animLoop — traite 2 chunks en attente par frame
function processChunkQueue() {
  let done = 0;
  while (chunkQueue.length > 0 && done < 2) {
    const [cx, cy] = chunkQueue.shift();
    generateChunk(cx, cy);
    done++;
  }
}

// ══════════════════════════════════════════════════════
// STATE
// ══════════════════════════════════════════════════════
let authToken = localStorage.getItem('game_token') || null;
let myChar    = null;
let mapData   = { resource_nodes: [], buildings: [], characters: [], settlements: [] };

const game = {
  camX: 14400, camY: 14400,
  zoom: 0.15,  // vue initiale ~6km de large
  dragging: false, dragStartX: 0, dragStartY: 0,
  dragStartCamX: 0, dragStartCamY: 0,
  mouseMoved: false,
  buildMode: null,
  ctxWorldX: 0, ctxWorldY: 0, ctxTarget: null,
  _previewX: undefined, _previewY: undefined,
};

// ══════════════════════════════════════════════════════
// API
// ══════════════════════════════════════════════════════
async function api(method, path, body = null) {
  const opts = {
    method,
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
  };
  if (authToken) opts.headers['Authorization'] = `Bearer ${authToken}`;
  if (body) opts.body = JSON.stringify(body);
  const res  = await fetch(API_BASE + path, opts);
  const json = await res.json().catch(() => ({}));
  if (!res.ok) throw json;
  return json;
}

// ══════════════════════════════════════════════════════
// AUTH
// ══════════════════════════════════════════════════════
function switchTab(tab) {
  document.getElementById('form-login').style.display    = tab === 'login' ? '' : 'none';
  document.getElementById('form-register').style.display = tab === 'register' ? '' : 'none';
  document.querySelectorAll('.auth-tab').forEach((el, i) => {
    el.classList.toggle('active', (i === 0) === (tab === 'login'));
  });
  document.getElementById('auth-error').textContent = '';
}

async function doLogin() {
  const email    = document.getElementById('login-email').value;
  const password = document.getElementById('login-password').value;
  try { onAuthSuccess(await api('POST', '/auth/login', { email, password })); }
  catch (e) { showAuthError(e?.message || e?.email || 'Identifiants incorrects.'); }
}

async function doRegister() {
  const body = {
    name: document.getElementById('reg-name').value,
    email: document.getElementById('reg-email').value,
    character_name: document.getElementById('reg-char').value,
    password: document.getElementById('reg-password').value,
    password_confirmation: document.getElementById('reg-password-confirm').value,
  };
  try { onAuthSuccess(await api('POST', '/auth/register', body)); }
  catch (e) {
    showAuthError(e?.errors ? Object.values(e.errors).flat().join(' ') : (e?.message || 'Erreur.'));
  }
}

function onAuthSuccess(data) {
  authToken = data.token;
  localStorage.setItem('game_token', authToken);
  myChar = { ...data.character, inventory: {} };
  startGame();
}

async function doLogout() {
  try { await api('POST', '/auth/logout'); } catch (_) {}
  authToken = null; localStorage.removeItem('game_token'); location.reload();
}

function showAuthError(msg) { document.getElementById('auth-error').textContent = msg; }

// ══════════════════════════════════════════════════════
// GAME INIT
// ══════════════════════════════════════════════════════
function startGame() {
  document.getElementById('auth-screen').style.display = 'none';
  document.getElementById('hud-top').style.display     = '';
  document.getElementById('hud-bottom').style.display  = '';
  document.getElementById('canvas-wrap').style.display = '';
  document.getElementById('sidebar').style.display     = '';

  initCanvas();
  centerOnPlayer();
  pollState();
  pollMap();
  setInterval(pollState, POLL_MS);
  setInterval(pollMap,   MAP_POLL_MS);
  requestAnimationFrame(animLoop);
}

// ══════════════════════════════════════════════════════
// CANVAS
// ══════════════════════════════════════════════════════
let canvas, ctx;

function initCanvas() {
  canvas = document.getElementById('game-canvas');
  ctx    = canvas.getContext('2d');
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);
  canvas.addEventListener('mousedown', onMouseDown);
  canvas.addEventListener('mousemove', onMouseMove);
  canvas.addEventListener('mouseup',   onMouseUp);
  canvas.addEventListener('click',     onClick);
  canvas.addEventListener('wheel',     onWheel, { passive: false });
  document.addEventListener('contextmenu', onRightClick);
}

function resizeCanvas() {
  const wrap = document.getElementById('canvas-wrap');
  canvas.width  = wrap.clientWidth;
  canvas.height = wrap.clientHeight;
}

function worldToScreen(wx, wy) {
  return { x: (wx - game.camX) * game.zoom, y: (wy - game.camY) * game.zoom };
}
function screenToWorld(sx, sy) {
  return { x: sx / game.zoom + game.camX, y: sy / game.zoom + game.camY };
}
function centerOnPlayer() {
  if (!myChar || !canvas) return;
  game.camX = myChar.pos_x - (canvas.width  / 2) / game.zoom;
  game.camY = myChar.pos_y - (canvas.height / 2) / game.zoom;
}

// ══════════════════════════════════════════════════════
// RENDER
// ══════════════════════════════════════════════════════
function animLoop() {
  try {
    // Interpolation mouvement
    if (myChar?.movement) {
      const now      = Date.now();
      const started  = new Date(myChar.movement.started_at).getTime();
      const arrives  = new Date(myChar.movement.arrives_at).getTime();
      const total    = arrives - started;
      const progress = total > 0 ? Math.min(1, (now - started) / total) : 1;
      myChar.pos_x = myChar.movement.from_x + (myChar.movement.to_x - myChar.movement.from_x) * progress;
      myChar.pos_y = myChar.movement.from_y + (myChar.movement.to_y - myChar.movement.from_y) * progress;
      if (progress >= 1) myChar.movement = null;
    }
    processChunkQueue(); // générer 2 chunks en attente
    renderFrame();
  } catch(err) {
    console.error('animLoop error:', err);
  }
  requestAnimationFrame(animLoop);
}

function renderFrame() {
  if (!ctx || !canvas) return;
  const W = canvas.width, H = canvas.height;
  ctx.clearRect(0, 0, W, H);

  // ── Chunks terrain ──
  ctx.imageSmoothingEnabled = game.zoom < 0.5;
  const chunkScreen = CHUNK_SIZE * game.zoom;
  const startCX = Math.max(0, Math.floor(game.camX / CHUNK_SIZE));
  const startCY = Math.max(0, Math.floor(game.camY / CHUNK_SIZE));
  const endCX   = Math.min(NUM_CHUNKS - 1, Math.ceil((game.camX + W / game.zoom) / CHUNK_SIZE));
  const endCY   = Math.min(NUM_CHUNKS - 1, Math.ceil((game.camY + H / game.zoom) / CHUNK_SIZE));

  for (let cy = startCY; cy <= endCY; cy++) {
    for (let cx = startCX; cx <= endCX; cx++) {
      const sx    = (cx * CHUNK_SIZE - game.camX) * game.zoom;
      const sy    = (cy * CHUNK_SIZE - game.camY) * game.zoom;
      const chunk = requestChunk(cx, cy);
      if (chunk) {
        ctx.drawImage(chunk, sx, sy, chunkScreen, chunkScreen);
      } else {
        // Placeholder pendant la génération
        const nx = (cx + 0.5) / NUM_CHUNKS, ny = (cy + 0.5) / NUM_CHUNKS;
        const [r, g, b] = getTerrainColor(nx, ny);
        ctx.fillStyle = `rgb(${r},${g},${b})`;
        ctx.fillRect(sx, sy, chunkScreen + 1, chunkScreen + 1);
      }
    }
  }

  // ── Eau animée (vague subtile sur les bords) ──
  const t = Date.now() / 3000;
  ctx.fillStyle = `rgba(60,120,180,${0.04 + Math.sin(t) * 0.02})`;
  ctx.fillRect(0, 0, W, H);

  // ── Ressources ──
  const nodeR = Math.max(3, 9 * game.zoom);
  for (const node of mapData.resource_nodes) {
    if (node.depleted) continue;
    const s = worldToScreen(node.pos_x, node.pos_y);
    if (s.x < -20 || s.x > W+20 || s.y < -20 || s.y > H+20) continue;

    // Ombre
    ctx.beginPath();
    ctx.arc(s.x + 1, s.y + 2, nodeR, 0, Math.PI*2);
    ctx.fillStyle = 'rgba(0,0,0,0.3)';
    ctx.fill();

    // Cercle ressource
    ctx.beginPath();
    ctx.arc(s.x, s.y, nodeR, 0, Math.PI*2);
    ctx.fillStyle = RESOURCE_COLORS[node.type];
    ctx.fill();
    ctx.strokeStyle = 'rgba(255,255,255,0.5)';
    ctx.lineWidth = 1;
    ctx.stroke();

    if (game.zoom > 0.04) {
      ctx.font = `${Math.max(9, 11 * game.zoom)}px serif`;
      ctx.textAlign = 'center';
      ctx.fillText(RESOURCE_ICONS[node.type], s.x, s.y - nodeR - 2);
    }
  }

  // ── Bâtiments ──
  for (const b of mapData.buildings) {
    const s  = worldToScreen(b.pos_x, b.pos_y);
    if (s.x < -40 || s.x > W+40 || s.y < -40 || s.y > H+40) continue;
    const sz = Math.max(6, 18 * game.zoom);
    const col = BUILDING_COLORS[b.type] || '#aaa';

    ctx.fillStyle = b.is_complete ? col : col + '88';
    ctx.fillRect(s.x - sz/2, s.y - sz/2, sz, sz);
    ctx.strokeStyle = b.is_complete ? 'rgba(255,255,255,0.8)' : '#f90';
    ctx.lineWidth = 1.5;
    ctx.strokeRect(s.x - sz/2, s.y - sz/2, sz, sz);

    if (!b.is_complete) {
      const bw = sz * 1.5;
      ctx.fillStyle = 'rgba(0,0,0,0.5)';
      ctx.fillRect(s.x - bw/2, s.y + sz/2 + 3, bw, 4);
      ctx.fillStyle = '#f90';
      ctx.fillRect(s.x - bw/2, s.y + sz/2 + 3, bw * b.progress, 4);
    }
    if (game.zoom > 0.04) {
      ctx.fillStyle = '#fff';
      ctx.font = `bold ${Math.max(8, 10 * game.zoom)}px sans-serif`;
      ctx.textAlign = 'center';
      ctx.fillText(b.name.substring(0, 14), s.x, s.y - sz/2 - 4);
    }
  }

  // ── Colonies ──
  for (const st of mapData.settlements) {
    const s = worldToScreen(st.pos_x, st.pos_y);
    const r = st.radius * game.zoom;
    ctx.beginPath();
    ctx.arc(s.x, s.y, r, 0, Math.PI*2);
    ctx.strokeStyle = 'rgba(228,69,96,0.45)';
    ctx.lineWidth = 2;
    ctx.setLineDash([8, 5]);
    ctx.stroke();
    ctx.setLineDash([]);
    if (game.zoom > 0.02) {
      ctx.fillStyle = '#e94560';
      ctx.font = `bold ${Math.max(9, 12 * game.zoom)}px sans-serif`;
      ctx.textAlign = 'center';
      ctx.fillText(`${st.level_name} — ${st.name}`, s.x, s.y - r - 5);
    }
  }

  // ── Autres joueurs ──
  for (const c of mapData.characters) {
    if (myChar && c.id === myChar.id) continue;
    const s = worldToScreen(c.pos_x, c.pos_y);
    ctx.beginPath();
    ctx.arc(s.x, s.y, Math.max(4, 8 * game.zoom), 0, Math.PI*2);
    ctx.fillStyle = '#ff9800';
    ctx.fill();
    ctx.strokeStyle = '#fff';
    ctx.lineWidth = 1.5;
    ctx.stroke();
    if (game.zoom > 0.04) {
      ctx.fillStyle = '#fff';
      ctx.font = `${Math.max(9, 11 * game.zoom)}px sans-serif`;
      ctx.textAlign = 'center';
      ctx.fillText(c.name, s.x, s.y - 12 * game.zoom);
    }
  }

  // ── Mon personnage ──
  if (myChar) {
    const s = worldToScreen(myChar.pos_x, myChar.pos_y);
    const r = Math.max(6, 10 * game.zoom);

    // Halo pulsant
    const pulse = 0.85 + Math.sin(Date.now() / 400) * 0.15;
    ctx.beginPath();
    ctx.arc(s.x, s.y, (r + 5) * pulse, 0, Math.PI*2);
    ctx.fillStyle = 'rgba(228,69,96,0.18)';
    ctx.fill();

    // Corps
    ctx.beginPath();
    ctx.arc(s.x, s.y, r, 0, Math.PI*2);
    ctx.fillStyle = '#e94560';
    ctx.fill();
    ctx.strokeStyle = '#fff';
    ctx.lineWidth = 2;
    ctx.stroke();

    if (game.zoom > 0.03) {
      ctx.fillStyle = '#fff';
      ctx.font = `bold ${Math.max(10, 13 * game.zoom)}px sans-serif`;
      ctx.textAlign = 'center';
      ctx.fillText(myChar.name, s.x, s.y - r - 6);
    }

    // Ligne vers destination
    if (myChar.movement) {
      const dest = worldToScreen(myChar.movement.to_x, myChar.movement.to_y);
      ctx.beginPath();
      ctx.moveTo(s.x, s.y);
      ctx.lineTo(dest.x, dest.y);
      ctx.strokeStyle = 'rgba(228,69,96,0.6)';
      ctx.lineWidth = 1.5;
      ctx.setLineDash([6, 8]);
      ctx.stroke();
      ctx.setLineDash([]);
      ctx.beginPath();
      ctx.arc(dest.x, dest.y, 4, 0, Math.PI*2);
      ctx.fillStyle = 'rgba(228,69,96,0.8)';
      ctx.fill();
    }
  }

  // ── Aperçu construction ──
  if (game.buildMode && game._previewX !== undefined) {
    const s  = worldToScreen(game._previewX, game._previewY);
    const sz = Math.max(8, 18 * game.zoom);
    ctx.fillStyle = 'rgba(228,69,96,0.3)';
    ctx.strokeStyle = '#e94560';
    ctx.lineWidth = 2;
    ctx.setLineDash([5, 4]);
    ctx.fillRect(s.x - sz/2, s.y - sz/2, sz, sz);
    ctx.strokeRect(s.x - sz/2, s.y - sz/2, sz, sz);
    ctx.setLineDash([]);
  }

  // ── Minimap ──
  renderMinimap();
}

// Minimap en bas à gauche
function renderMinimap() {
  const MW = 140, MH = 140;
  const MX = 10, MY = canvas.height - MH - 10;
  const scale = MW / WORLD_W;

  ctx.fillStyle = 'rgba(10,20,40,0.75)';
  ctx.fillRect(MX, MY, MW, MH);
  ctx.strokeStyle = '#0f3460';
  ctx.lineWidth = 1;
  ctx.strokeRect(MX, MY, MW, MH);

  // Dessiner les chunks visibles en miniature
  const step = 4; // 1 pixel minimap = 4 pixels chunk à la résolution minimap
  for (let cy = 0; cy < NUM_CHUNKS; cy += step) {
    for (let cx = 0; cx < NUM_CHUNKS; cx += step) {
      const nx = (cx + 0.5) / NUM_CHUNKS;
      const ny = (cy + 0.5) / NUM_CHUNKS;
      const [r, g, b] = getTerrainColor(nx, ny);
      ctx.fillStyle = `rgb(${r},${g},${b})`;
      const px = MX + cx * (MW / NUM_CHUNKS);
      const py = MY + cy * (MH / NUM_CHUNKS);
      ctx.fillRect(px, py, (MW / NUM_CHUNKS) * step + 0.5, (MH / NUM_CHUNKS) * step + 0.5);
    }
  }

  // Viewport rectangle
  const vx = MX + (game.camX / WORLD_W) * MW;
  const vy = MY + (game.camY / WORLD_H) * MH;
  const vw = (canvas.width  / game.zoom / WORLD_W) * MW;
  const vh = (canvas.height / game.zoom / WORLD_H) * MH;
  ctx.strokeStyle = 'rgba(255,255,255,0.6)';
  ctx.lineWidth = 1;
  ctx.strokeRect(Math.max(MX, vx), Math.max(MY, vy),
    Math.min(vw, MW - (vx - MX)), Math.min(vh, MH - (vy - MY)));

  // Joueur sur minimap
  if (myChar) {
    ctx.beginPath();
    ctx.arc(MX + (myChar.pos_x / WORLD_W) * MW, MY + (myChar.pos_y / WORLD_H) * MH, 3, 0, Math.PI*2);
    ctx.fillStyle = '#e94560';
    ctx.fill();
  }
}

// ══════════════════════════════════════════════════════
// MOUSE
// ══════════════════════════════════════════════════════
function onMouseDown(e) {
  if (e.button !== 0) return;
  game.dragging = true; game.mouseMoved = false;
  game.dragStartX = e.clientX; game.dragStartY = e.clientY;
  game.dragStartCamX = game.camX; game.dragStartCamY = game.camY;
}

function onMouseMove(e) {
  const rect = canvas.getBoundingClientRect();
  const wp   = screenToWorld(e.clientX - rect.left, e.clientY - rect.top);

  document.getElementById('coords-display').textContent =
    `${(wp.x/1000).toFixed(2)}km, ${(wp.y/1000).toFixed(2)}km`;

  if (game.buildMode) { game._previewX = wp.x; game._previewY = wp.y; }

  if (game.dragging) {
    const dx = e.clientX - game.dragStartX, dy = e.clientY - game.dragStartY;
    if (Math.abs(dx) > 3 || Math.abs(dy) > 3) game.mouseMoved = true;
    game.camX = game.dragStartCamX - dx / game.zoom;
    game.camY = game.dragStartCamY - dy / game.zoom;
  }

  showTooltip(e, wp);
}

function onMouseUp(e) { game.dragging = false; }

function onClick(e) {
  if (game.mouseMoved) return;
  hideContextMenu();
  const rect = canvas.getBoundingClientRect();
  const wp   = screenToWorld(e.clientX - rect.left, e.clientY - rect.top);
  if (game.buildMode) { confirmBuild(wp.x, wp.y); return; }
  doMove(wp.x, wp.y);
}

function onRightClick(e) {
  e.preventDefault();
  if (!canvas || !myChar) return;

  const wrap = document.getElementById('canvas-wrap');
  if (!wrap || wrap.style.display === 'none') return;
  const wrapRect = wrap.getBoundingClientRect();
  if (e.clientX < wrapRect.left || e.clientX > wrapRect.right ||
      e.clientY < wrapRect.top  || e.clientY > wrapRect.bottom) return;

  if (game.buildMode) { cancelBuildMode(); return; }

  const rect = canvas.getBoundingClientRect();
  const wp   = screenToWorld(e.clientX - rect.left, e.clientY - rect.top);
  game.ctxWorldX = wp.x; game.ctxWorldY = wp.y; game.mouseMoved = false;

  const node = findNearestNode(wp.x, wp.y, 30 / game.zoom);
  game.ctxTarget = node;

  document.getElementById('ctx-move').style.display    = '';
  document.getElementById('ctx-harvest').style.display = node ? '' : 'none';
  document.getElementById('ctx-build-info').style.display = 'none';

  const menu   = document.getElementById('ctx-menu');
  const menuW  = 170, menuH = node ? 72 : 40;
  menu.style.left    = Math.min(e.clientX, window.innerWidth  - menuW) + 'px';
  menu.style.top     = Math.min(e.clientY, window.innerHeight - menuH) + 'px';
  menu.style.display = 'block';

  setTimeout(() => document.addEventListener('pointerdown', closeMenuOnce), 10);
}

function closeMenuOnce(e) {
  document.removeEventListener('pointerdown', closeMenuOnce);
  if (!document.getElementById('ctx-menu').contains(e.target)) hideContextMenu();
}

function onWheel(e) {
  e.preventDefault();
  const factor = e.deltaY < 0 ? 1.12 : 0.89;
  const rect   = canvas.getBoundingClientRect();
  const mx     = e.clientX - rect.left, my = e.clientY - rect.top;
  const wx = mx / game.zoom + game.camX, wy = my / game.zoom + game.camY;
  game.zoom = Math.max(0.01, Math.min(1.5, game.zoom * factor));
  game.camX = wx - mx / game.zoom;
  game.camY = wy - my / game.zoom;
}

function hideContextMenu() { document.getElementById('ctx-menu').style.display = 'none'; }

document.getElementById('ctx-move').onclick    = () => { doMove(game.ctxWorldX, game.ctxWorldY); hideContextMenu(); };
document.getElementById('ctx-harvest').onclick = () => { if (game.ctxTarget) doHarvest(game.ctxTarget.id); hideContextMenu(); };

// ══════════════════════════════════════════════════════
// TOOLTIP
// ══════════════════════════════════════════════════════
function showTooltip(e, wp) {
  const tooltip = document.getElementById('tooltip');
  const node    = findNearestNode(wp.x, wp.y, 25 / game.zoom);
  if (node) {
    tooltip.innerHTML = `${RESOURCE_ICONS[node.type]} <b>${node.type}</b><br>Quantité : ${node.quantity}/100<br>Distance : ${Math.round(findDist(wp.x, wp.y, node))} m`;
    tooltip.style.display = '';
    tooltip.style.left = (e.clientX + 14) + 'px';
    tooltip.style.top  = (e.clientY - 10) + 'px';
  } else {
    tooltip.style.display = 'none';
  }
}

function findDist(wx, wy, node) {
  if (!myChar) return 0;
  const dx = node.pos_x - myChar.pos_x, dy = node.pos_y - myChar.pos_y;
  return Math.sqrt(dx*dx + dy*dy);
}

function findNearestNode(wx, wy, threshold) {
  for (const n of mapData.resource_nodes) {
    if (n.depleted) continue;
    const dx = n.pos_x - wx, dy = n.pos_y - wy;
    if (Math.sqrt(dx*dx + dy*dy) < threshold) return n;
  }
  return null;
}

// ══════════════════════════════════════════════════════
// BUILD MODE
// ══════════════════════════════════════════════════════
function startBuildMode(type) {
  game.buildMode = type;
  const banner = document.getElementById('build-mode-banner');
  banner.textContent = `🏗 Construction : ${type} — Clic gauche pour placer · Clic droit pour annuler`;
  banner.style.display = '';
  canvas.style.cursor = 'cell';
}

function cancelBuildMode() {
  game.buildMode = null; game._previewX = game._previewY = undefined;
  document.getElementById('build-mode-banner').style.display = 'none';
  canvas.style.cursor = 'crosshair';
}

async function confirmBuild(wx, wy) {
  const type = game.buildMode;
  cancelBuildMode();
  await doBuild(type, wx, wy);
}

// ══════════════════════════════════════════════════════
// ACTIONS
// ══════════════════════════════════════════════════════
async function doMove(wx, wy) {
  if (!myChar) return;
  try {
    const res = await api('POST', '/game/move', { to_x: Math.round(wx), to_y: Math.round(wy) });
    myChar.movement = res.movement;
    const km = (res.movement.distance / 1000).toFixed(2);
    const min = Math.ceil(res.movement.travel_seconds / 60);
    setStatus(`🚶 En route… ${km} km · ~${min} min`);
  } catch (e) { setStatus('⚠ ' + (e?.error || e?.message || 'Erreur déplacement')); }
}

async function doHarvest(nodeId) {
  try {
    const res = await api('POST', '/game/harvest', { resource_node_id: nodeId });
    setStatus(`${RESOURCE_ICONS[res.harvest.resource_type]} Récolte (${res.harvest.duration}s)`);
  } catch (e) { setStatus('⚠ ' + (e?.error || e?.message || 'Erreur récolte')); }
}

async function doBuild(type, wx, wy) {
  try {
    await api('POST', '/game/build', { type, pos_x: Math.round(wx), pos_y: Math.round(wy) });
    setStatus(`🏗 Construction démarrée : ${type}`);
    pollMap();
  } catch (e) {
    setStatus('⚠ ' + (e?.error || (e?.errors ? Object.values(e.errors).flat().join(' ') : 'Erreur')));
  }
}

// ══════════════════════════════════════════════════════
// POLLING
// ══════════════════════════════════════════════════════
async function pollState() {
  try {
    const data = await api('GET', '/game/state');
    const c    = data.character;
    if (myChar) {
      myChar.id = c.id; myChar.name = c.name;
      myChar.speed = c.speed; myChar.capacity = c.capacity; myChar.weight = c.weight;
      if (data.movement) {
        myChar.movement = data.movement;
      } else if (!myChar.movement) {
        myChar.pos_x = c.pos_x; myChar.pos_y = c.pos_y;
      }
      myChar.inventory = data.inventory;
    }
    updateHUD(data);
  } catch (e) {
    if (e?.message === 'Unauthenticated.') {
      authToken = null; localStorage.removeItem('game_token'); location.reload();
    }
  }
}

async function pollMap() {
  if (!myChar) return;
  const margin = Math.max(2000, 800 / game.zoom);
  const params = `min_x=${myChar.pos_x - margin}&min_y=${myChar.pos_y - margin}&max_x=${myChar.pos_x + margin}&max_y=${myChar.pos_y + margin}`;
  try { mapData = await api('GET', `/map?${params}`); } catch (_) {}
}

// ══════════════════════════════════════════════════════
// HUD
// ══════════════════════════════════════════════════════
function updateHUD(data) {
  const c   = data.character;
  const inv = data.inventory || {};
  document.getElementById('hud-char-name').textContent  = c.name;
  document.getElementById('inv-wood').textContent  = inv.wood  || 0;
  document.getElementById('inv-stone').textContent = inv.stone || 0;
  document.getElementById('inv-food').textContent  = inv.food  || 0;

  const pct = c.capacity > 0 ? Math.round((c.weight / c.capacity) * 100) : 0;
  document.getElementById('weight-fill').style.width = pct + '%';
  document.getElementById('weight-text').textContent  = `${c.weight}/${c.capacity}`;

  const ap = document.getElementById('action-progress');
  if (data.movement) {
    const m = data.movement;
    const km  = ((Math.sqrt((m.to_x-m.from_x)**2 + (m.to_y-m.from_y)**2)) / 1000).toFixed(1);
    ap.style.display = '';
    document.getElementById('action-label').textContent = '🚶';
    document.getElementById('action-bar').style.width   = Math.round(m.progress * 100) + '%';
    document.getElementById('action-time').textContent  = formatTime(m.remaining_seconds);
    setStatus(`En route (${km} km restant)`);
  } else if (data.harvest) {
    const h = data.harvest;
    ap.style.display = '';
    document.getElementById('action-label').textContent = RESOURCE_ICONS[h.resource_type] || '⛏';
    document.getElementById('action-bar').style.width   = Math.round(h.progress * 100) + '%';
    document.getElementById('action-time').textContent  = formatTime(h.remaining_seconds);
    setStatus(`Récolte ${h.resource_type} ×${h.quantity}`);
  } else {
    ap.style.display = 'none';
    if (!document.getElementById('status-msg').textContent.startsWith('⚠')) setStatus('Prêt.');
  }
}

function formatTime(seconds) {
  if (seconds >= 60) return `${Math.floor(seconds/60)}m${seconds%60}s`;
  return `${seconds}s`;
}

function setStatus(msg) {
  document.getElementById('status-msg').textContent = msg;
  if (msg.startsWith('⚠')) setTimeout(() => {
    if (document.getElementById('status-msg').textContent === msg) setStatus('Prêt.');
  }, 4000);
}

// Fonctions globales appelées depuis HTML
window.switchTab       = switchTab;
window.doLogin         = doLogin;
window.doRegister      = doRegister;
window.doLogout        = doLogout;
window.startBuildMode  = startBuildMode;
window.centerOnPlayer  = () => { centerOnPlayer(); };

// ══════════════════════════════════════════════════════
// AUTO-CONNECT
// ══════════════════════════════════════════════════════
if (authToken) {
  api('GET', '/game/state').then(data => {
    myChar = { ...data.character, movement: data.movement, inventory: data.inventory };
    startGame();
  }).catch(() => { authToken = null; localStorage.removeItem('game_token'); });
}
