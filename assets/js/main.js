/* ============================================================
   assets/js/main.js  –  El Barril
   ============================================================ */

'use strict';

/* ── Utilidades ─────────────────────────────────────── */
const $ = sel => document.querySelector(sel);
const $$ = sel => [...document.querySelectorAll(sel)];

/** Muestra un toast Bootstrap */
function showToast(msg, type = 'success') {
  const container = $('#toast-container') || (() => {
    const el = document.createElement('div');
    el.id = 'toast-container';
    el.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    el.style.zIndex = 9999;
    document.body.appendChild(el);
    return el;
  })();

  const id = 'toast-' + Date.now();
  const icons = { success: 'check-circle-fill', error: 'exclamation-triangle-fill', info: 'info-circle-fill' };
  const colors = { success: '#7dd97f', error: '#f08080', info: '#c9a84c' };

  container.insertAdjacentHTML('beforeend', `
    <div id="${id}" class="toast align-items-center border-0" role="alert" style="background:#1c1c1c;border:1px solid #2a2a2a!important;">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2" style="color:#e8e0d4;font-size:.88rem;">
          <i class="bi bi-${icons[type]}" style="color:${colors[type]}"></i>
          ${msg}
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>`);

  const el = document.getElementById(id);
  const toast = new bootstrap.Toast(el, { delay: 3500 });
  toast.show();
  el.addEventListener('hidden.bs.toast', () => el.remove());
}

/** Actualiza el badge del carrito en el navbar */
function updateCartBadge(delta) {
  const badge = document.querySelector('#mainNav .badge');
  const cartLink = document.querySelector('#mainNav a[href*="carrito"]');
  if (badge) {
    const current = parseInt(badge.textContent) || 0;
    const nuevo   = current + delta;
    if (nuevo <= 0) badge.remove();
    else badge.textContent = nuevo;
  } else if (delta > 0 && cartLink) {
    cartLink.insertAdjacentHTML('beforeend',
      `<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold text-dark">${delta}</span>`);
  }
}

/* ── Agregar al Carrito (catálogo / detalle) ────────── */
document.addEventListener('click', async function(e) {
  const btn = e.target.closest('.btn-add-cart');
  if (!btn) return;
  e.preventDefault();

  const productId = btn.dataset.id;
  const qty       = parseInt(document.querySelector(`#qty-${productId}`)?.value ?? 1);

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

  try {
    const res  = await fetch('ajax/carrito.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `action=add&producto_id=${productId}&cantidad=${qty}`
    });
    const data = await res.json();

    if (data.ok) {
      showToast(data.msg || 'Producto agregado al carrito');
      updateCartBadge(qty);
    } else {
      showToast(data.msg || 'Error al agregar', 'error');
    }
  } catch {
    showToast('Error de conexión', 'error');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-cart-plus"></i> Agregar';
  }
});

/* ── Eliminar del Carrito ───────────────────────────── */
document.addEventListener('click', async function(e) {
  const btn = e.target.closest('.btn-remove-cart');
  if (!btn) return;

  const itemId = btn.dataset.itemId;
  if (!confirm('¿Eliminar este producto del carrito?')) return;

  try {
    const res  = await fetch('ajax/carrito.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `action=remove&item_id=${itemId}`
    });
    const data = await res.json();
    if (data.ok) {
      const row = document.getElementById(`cart-item-${itemId}`);
      if (row) row.remove();
      updateCartTotals();
      updateCartBadge(-data.qty_removed);
      showToast('Producto eliminado');
      if (!document.querySelector('.cart-item')) location.reload();
    } else {
      showToast(data.msg || 'No se pudo eliminar', 'error');
    }
  } catch { showToast('Error de conexión', 'error'); }
});

/* ── Cambiar Cantidad en Carrito ────────────────────── */
document.addEventListener('change', async function(e) {
  const input = e.target.closest('.qty-input-cart');
  if (!input) return;

  const itemId  = input.dataset.itemId;
  const nuevaQty = Math.max(1, parseInt(input.value) || 1);
  input.value = nuevaQty;

  try {
    const res  = await fetch('ajax/carrito.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `action=update&item_id=${itemId}&cantidad=${nuevaQty}`
    });
    const data = await res.json();
    if (data.ok) {
      // Actualizar subtotal de la fila
      const subtotalEl = document.getElementById(`subtotal-${itemId}`);
      if (subtotalEl) subtotalEl.textContent = '$' + data.subtotal.toLocaleString('es-MX', { minimumFractionDigits: 2 });
      updateCartTotals();
    } else {
      showToast(data.msg || 'No se pudo actualizar', 'error');
    }
  } catch { showToast('Error de conexión', 'error'); }
});

/* ── Actualizar Total del Carrito ───────────────────── */
function updateCartTotals() {
  let total = 0;
  $$('[data-subtotal]').forEach(el => {
    const v = parseFloat(el.dataset.subtotal) || 0;
    total += v;
  });
  const totalEl = $('#cart-total');
  if (totalEl) totalEl.textContent = '$' + total.toLocaleString('es-MX', { minimumFractionDigits: 2 });
}

/* ── Búsqueda en tiempo real (catálogo) ─────────────── */
const searchInput = $('#search-input');
if (searchInput) {
  searchInput.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    $$('.product-card-wrap').forEach(wrap => {
      const name = wrap.querySelector('.card-title')?.textContent.toLowerCase() ?? '';
      const fab  = wrap.querySelector('.card-fab')?.textContent.toLowerCase() ?? '';
      wrap.style.display = (!q || name.includes(q) || fab.includes(q)) ? '' : 'none';
    });
  });
}

/* ── Preview de imagen al subir (admin) ─────────────── */
const imgFileInput = $('#img-file-input');
if (imgFileInput) {
  imgFileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      const preview = $('#img-preview');
      if (preview) { preview.src = e.target.result; preview.style.display = 'block'; }
    };
    reader.readAsDataURL(file);
  });
}

/* ── Confirmación antes de eliminar (admin) ─────────── */
document.addEventListener('submit', function(e) {
  const form = e.target.closest('form[data-confirm]');
  if (!form) return;
  if (!confirm(form.dataset.confirm || '¿Estás seguro?')) e.preventDefault();
});

/* ── Toggle visibilidad contraseña ─────────────────── */
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.toggle-pass');
  if (!btn) return;
  const input = document.getElementById(btn.dataset.target);
  if (!input) return;
  const isPass = input.type === 'password';
  input.type = isPass ? 'text' : 'password';
  btn.querySelector('i').className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
});
