fetch('/api/appointments')
  .then(r => r.json())
  .then(result => {
    const el = document.getElementById('appointments');
    if (!el) return;

    el.innerHTML = `<div class="alert alert-info mb-0">
      Loaded ${result.count} appointments from API (no page refresh).
    </div>`;
  });
