/**
 * MAINTFLOW — JavaScript Principal
 * Vanilla JS uniquement + Bootstrap 5
 */

// === Sidebar Mobile ===
window.openSidebar = function() {
  document.getElementById('sidebar')?.classList.add('open');
  document.getElementById('sidebarOverlay')?.classList.add('show');
  document.body.style.overflow = 'hidden';
};
window.closeSidebar = function() {
  document.getElementById('sidebar')?.classList.remove('open');
  document.getElementById('sidebarOverlay')?.classList.remove('show');
  document.body.style.overflow = '';
};

// Close sidebar on resize
window.addEventListener('resize', () => {
  if (window.innerWidth >= 1200) closeSidebar();
});

// === CSRF Helper ===
window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

window.fetchJSON = async function(url, options = {}) {
  const defaults = {
    headers: {
      'X-CSRF-TOKEN': window.csrfToken,
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
  };
  const response = await fetch(url, { ...defaults, ...options, headers: { ...defaults.headers, ...(options.headers || {}) } });
  return response.json();
};

// === Toast Notifications ===
window.showToast = function(message, type = 'success') {
  const container = document.getElementById('toastContainer') || createToastContainer();
  const id = 'toast-' + Date.now();
  const icons = { success: 'check-circle-fill', error: 'exclamation-triangle-fill', warning: 'exclamation-circle-fill', info: 'info-circle-fill' };
  const colors = { success: 'text-success', error: 'text-danger', warning: 'text-warning', info: 'text-info' };

  container.insertAdjacentHTML('beforeend', `
    <div id="${id}" class="toast align-items-center border-0 show shadow" role="alert" aria-live="assertive">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2">
          <i class="bi bi-${icons[type] || icons.info} ${colors[type] || ''}"></i>
          ${message}
        </div>
        <button type="button" class="btn-close me-2 m-auto" onclick="document.getElementById('${id}').remove()"></button>
      </div>
    </div>
  `);

  setTimeout(() => document.getElementById(id)?.remove(), 4000);
};

function createToastContainer() {
  const div = document.createElement('div');
  div.id = 'toastContainer';
  div.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;min-width:300px;';
  document.body.appendChild(div);
  return div;
}

// === Auto-dismiss alerts ===
document.querySelectorAll('.alert:not(.alert-warning)').forEach(alert => {
  setTimeout(() => {
    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
    bsAlert?.close();
  }, 5000);
});

// === AJAX Client Search ===
window.initClientSearch = function(inputId, resultsId, hiddenId) {
  const input = document.getElementById(inputId);
  const results = document.getElementById(resultsId);
  const hidden = document.getElementById(hiddenId);
  if (!input || !results) return;

  let timeout;
  input.addEventListener('input', () => {
    clearTimeout(timeout);
    if (input.value.length < 2) { results.innerHTML = ''; results.classList.remove('show'); return; }
    timeout = setTimeout(async () => {
      try {
        const data = await fetchJSON(`/api/clients/search?q=${encodeURIComponent(input.value)}`);
        if (!data.length) { results.innerHTML = '<div class="dropdown-item text-muted">Aucun résultat</div>'; }
        else {
          results.innerHTML = data.map(c => `
            <div class="dropdown-item cursor-pointer" onclick="selectClient(${c.id},'${c.company_name}','${inputId}','${hiddenId}','${resultsId}')">
              <strong>${c.company_name}</strong>
              ${c.contact_name ? `<small class="text-muted d-block">${c.contact_name}${c.city ? ' — ' + c.city : ''}</small>` : ''}
            </div>
          `).join('');
        }
        results.classList.add('show');
      } catch(e) { console.error(e); }
    }, 300);
  });

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !results.contains(e.target)) {
      results.classList.remove('show');
    }
  });
};

window.selectClient = function(id, name, inputId, hiddenId, resultsId) {
  document.getElementById(inputId).value = name;
  document.getElementById(hiddenId).value = id;
  document.getElementById(resultsId).classList.remove('show');
};

// === Signature Pad ===
window.initSignaturePad = function(canvasId) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return null;

  const ctx = canvas.getContext('2d');
  let drawing = false;
  let lastX = 0, lastY = 0;

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const touch = e.touches ? e.touches[0] : e;
    return { x: touch.clientX - rect.left, y: touch.clientY - rect.top };
  }

  function startDraw(e) {
    drawing = true;
    const pos = getPos(e);
    lastX = pos.x; lastY = pos.y;
    e.preventDefault();
  }

  function draw(e) {
    if (!drawing) return;
    e.preventDefault();
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(lastX, lastY);
    ctx.lineTo(pos.x, pos.y);
    ctx.strokeStyle = '#111';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.stroke();
    lastX = pos.x; lastY = pos.y;
  }

  function stopDraw() { drawing = false; }

  canvas.addEventListener('mousedown', startDraw);
  canvas.addEventListener('mousemove', draw);
  canvas.addEventListener('mouseup', stopDraw);
  canvas.addEventListener('mouseleave', stopDraw);
  canvas.addEventListener('touchstart', startDraw, { passive: false });
  canvas.addEventListener('touchmove', draw, { passive: false });
  canvas.addEventListener('touchend', stopDraw);

  return {
    clear: () => ctx.clearRect(0, 0, canvas.width, canvas.height),
    isEmpty: () => {
      const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
      return !data.some((v, i) => i % 4 === 3 && v !== 0);
    },
    toDataURL: () => canvas.toDataURL('image/png'),
  };
};

// === Photo Upload ===
window.initPhotoUpload = function(dropzoneId, inputId, interventionId) {
  const dropzone = document.getElementById(dropzoneId);
  const input = document.getElementById(inputId);
  if (!dropzone || !input) return;

  dropzone.addEventListener('click', () => input.click());
  dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('border-primary'); });
  dropzone.addEventListener('dragleave', () => dropzone.classList.remove('border-primary'));
  dropzone.addEventListener('drop', e => {
    e.preventDefault();
    dropzone.classList.remove('border-primary');
    uploadPhotos(e.dataTransfer.files, interventionId);
  });

  input.addEventListener('change', () => uploadPhotos(input.files, interventionId));
};

async function uploadPhotos(files, interventionId) {
  const formData = new FormData();
  [...files].forEach(f => formData.append('photos[]', f));
  formData.append('type', document.getElementById('photoType')?.value || 'general');

  try {
    const res = await fetch(`/interventions/${interventionId}/photos`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': window.csrfToken },
      body: formData,
    });
    const data = await res.json();
    if (data.success) {
      data.photos.forEach(addPhotoToGallery);
      showToast(`${data.photos.length} photo(s) ajoutée(s) avec succès.`);
    }
  } catch(e) {
    showToast('Erreur lors de l\'upload.', 'error');
  }
}

function addPhotoToGallery(photo) {
  const grid = document.getElementById('photoGrid');
  if (!grid) return;
  grid.insertAdjacentHTML('beforeend', `
    <div class="mf-photo-item" id="photo-${photo.id}">
      <img src="${photo.thumbnail_url}" alt="" loading="lazy">
      <div class="mf-photo-overlay">
        <a href="${photo.url}" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-zoom-in"></i></a>
        <button class="btn btn-sm btn-danger" onclick="deletePhoto(${photo.id}, this)"><i class="bi bi-trash"></i></button>
      </div>
    </div>
  `);
}

window.deletePhoto = async function(photoId, btn) {
  if (!confirm('Supprimer cette photo ?')) return;
  const interventionId = document.getElementById('interventionId')?.value;
  try {
    const data = await fetchJSON(`/interventions/${interventionId}/photos/${photoId}`, { method: 'DELETE' });
    if (data.success) {
      document.getElementById(`photo-${photoId}`)?.remove();
      showToast('Photo supprimée.');
    }
  } catch(e) {
    showToast('Erreur lors de la suppression.', 'error');
  }
};

// === Status Quick Update ===
window.updateInterventionStatus = async function(interventionId, status, btn) {
  try {
    const data = await fetchJSON(`/interventions/${interventionId}/statut`, {
      method: 'PATCH',
      body: JSON.stringify({ status }),
    });
    if (data.success) {
      showToast('Statut mis à jour.');
      setTimeout(() => location.reload(), 800);
    }
  } catch(e) {
    showToast('Erreur.', 'error');
  }
};

// === Dismiss Reminder ===
window.dismissReminder = async function(reminderId, el) {
  try {
    await fetchJSON(`/rappels/${reminderId}/ignorer`, { method: 'PATCH' });
    el?.closest('[data-reminder]')?.remove();
    showToast('Rappel ignoré.');
  } catch(e) {}
};

// === Charts (Chart.js from CDN) ===
window.initMonthlyChart = function(canvasId, data) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || !window.Chart) return;
  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: data.map(d => d.month),
      datasets: [
        { label: 'Total', data: data.map(d => d.total), backgroundColor: 'rgba(79,70,229,.15)', borderColor: 'rgba(79,70,229,1)', borderWidth: 2, borderRadius: 6 },
        { label: 'Terminées', data: data.map(d => d.done), backgroundColor: 'rgba(16,185,129,.15)', borderColor: 'rgba(16,185,129,1)', borderWidth: 2, borderRadius: 6 },
      ],
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { position: 'top', labels: { font: { size: 12 } } } },
      scales: { y: { beginAtZero: true, grid: { color: '#f3f4f6' } }, x: { grid: { display: false } } },
    },
  });
};

window.initStatusChart = function(canvasId, statusData) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || !window.Chart) return;
  const labels = { en_attente: 'En attente', en_cours: 'En cours', termine: 'Terminé', annule: 'Annulé', urgent: 'Urgent' };
  const colors = { en_attente: '#f59e0b', en_cours: '#3b82f6', termine: '#10b981', annule: '#9ca3af', urgent: '#ef4444' };
  const keys = Object.keys(statusData);
  new Chart(canvas, {
    type: 'doughnut',
    data: {
      labels: keys.map(k => labels[k] || k),
      datasets: [{ data: Object.values(statusData), backgroundColor: keys.map(k => colors[k] || '#9ca3af'), borderWidth: 0 }],
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { position: 'right', labels: { font: { size: 12 }, padding: 12 } } },
      cutout: '65%',
    },
  });
};
