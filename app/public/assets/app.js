'use strict';

// ── Toast system ──────────────────────────────────────────────────────────────
function showToast(type, msg) {
  const container = document.getElementById('toast-container');
  if (!container) return;

  const icons  = { success:'bi-check-circle-fill', danger:'bi-x-circle-fill', warning:'bi-exclamation-triangle-fill', info:'bi-info-circle-fill' };
  const colors = { success:'#4ade80', danger:'#f87171', warning:'#fbbf24', info:'#60a5fa' };
  const icon   = icons[type]  || icons.info;
  const color  = colors[type] || colors.info;

  const el = document.createElement('div');
  el.className = 'toast app-toast align-items-center show mb-2';
  el.setAttribute('role', 'alert');
  el.innerHTML = `
    <div class="d-flex align-items-center gap-2 px-3 py-2">
      <i class="bi ${icon}" style="color:${color};font-size:1.1rem;flex-shrink:0"></i>
      <div class="flex-grow-1 small fw-500">${msg}</div>
      <button type="button" class="btn-close btn-close-white ms-2 flex-shrink-0" aria-label="Close"></button>
    </div>`;

  container.appendChild(el);
  el.querySelector('.btn-close').addEventListener('click', () => _dismissToast(el));
  setTimeout(() => _dismissToast(el), 3800);
}

function _dismissToast(el) {
  el.style.transition = 'opacity .3s ease, transform .3s ease';
  el.style.opacity = '0';
  el.style.transform = 'translateY(6px)';
  setTimeout(() => el.remove(), 320);
}

// ── Animated counters (IntersectionObserver) ──────────────────────────────────
(function () {
  const els = document.querySelectorAll('[data-counter]');
  if (!els.length) return;

  const obs = new IntersectionObserver((entries) => {
    entries.forEach(({ isIntersecting, target: el }) => {
      if (!isIntersecting || el.dataset.animated) return;
      el.dataset.animated = '1';
      obs.unobserve(el);

      const target   = parseInt(el.getAttribute('data-counter'), 10);
      const duration = 750;
      const start    = performance.now();
      const tick = (now) => {
        const t    = Math.min((now - start) / duration, 1);
        const ease = 1 - Math.pow(1 - t, 3);
        el.textContent = Math.round(ease * target);
        if (t < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    });
  });

  els.forEach(el => obs.observe(el));
}());

// ── DOM-ready features ────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {

  // Live table search
  const searchInput = document.getElementById('table-search');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  // Cancel confirmation modal
  let pendingForm = null;
  document.querySelectorAll('.js-confirm-cancel').forEach(form => {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      pendingForm = this;
      const modal = document.getElementById('confirmCancelModal');
      if (modal) {
        new bootstrap.Modal(modal).show();
      } else {
        this.submit();
      }
    });
  });
  document.getElementById('confirmCancelBtn')?.addEventListener('click', () => {
    if (pendingForm) pendingForm.submit();
  });

  // Status filter tabs
  document.querySelectorAll('.status-tab').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.status-tab').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const filter = this.dataset.filter;
      document.querySelectorAll('tbody tr[data-status]').forEach(row => {
        row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
      });
      const s = document.getElementById('table-search');
      if (s) s.value = '';
    });
  });

  // Appointment detail modal (click row)
  document.querySelectorAll('tr.appt-row').forEach(row => {
    row.addEventListener('click', function (e) {
      if (e.target.closest('button, a, form, input, select')) return;
      const d = this.dataset;
      const modal = document.getElementById('apptDetailModal');
      const body  = document.getElementById('apptDetailBody');
      if (!modal || !body) return;

      const field = (label, val) => val
        ? `<div class="col-6 col-sm-6"><div class="small mb-1" style="color:var(--muted)">${label}</div><div class="fw-semibold small">${val}</div></div>`
        : '';

      body.innerHTML = `
        <div class="row g-3">
          ${field('Service', d.service)}
          <div class="col-6"><div class="small mb-1" style="color:var(--muted)">Status</div>
            <span class="status-badge status-${d.status}">${d.status}</span></div>
          ${field('Device', d.deviceType)}
          ${d.deviceModel ? field('Model', d.deviceModel) : ''}
          ${d.customer   ? field('Customer', d.customer)  : ''}
          ${field('Scheduled', d.time)}
          ${field('Technician', d.tech || 'Not assigned')}
          ${d.issue ? `<div class="col-12">
            <div class="small mb-1" style="color:var(--muted)">Issue Description</div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:.6rem .8rem;font-size:.88rem;line-height:1.5">${d.issue}</div>
          </div>` : ''}
          ${d.note ? `<div class="col-12">
            <div class="small mb-1" style="color:#f87171"><i class="bi bi-info-circle me-1"></i>Admin Note</div>
            <div style="background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.2);border-radius:8px;padding:.6rem .8rem;font-size:.88rem">${d.note}</div>
          </div>` : ''}
        </div>`;

      new bootstrap.Modal(modal).show();
    });
  });

  // Service info card (create appointment form)
  const serviceSelect = document.getElementById('service-select');
  const serviceInfo   = document.getElementById('service-info');
  if (serviceSelect && serviceInfo && window.servicesData) {
    const update = () => {
      const svc = window.servicesData[serviceSelect.value];
      if (!svc) { serviceInfo.innerHTML = ''; return; }
      const est = svc.estimated_minutes
        ? `<div class="small mt-2" style="color:var(--gold)"><i class="bi bi-clock me-1"></i>~${svc.estimated_minutes} min estimated</div>`
        : '';
      serviceInfo.innerHTML = `
        <div class="fw-semibold mb-1">${svc.name}</div>
        <div class="small" style="color:var(--muted);line-height:1.5">${svc.description || 'No description available.'}</div>
        ${est}`;
    };
    serviceSelect.addEventListener('change', update);
    update();
  }

});
