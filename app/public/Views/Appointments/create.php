<?php
$services = $services ?? [];
$errors = $errors ?? [];
$old = $old ?? [];

ob_start();
?>

<div class="d-flex align-items-start justify-content-between gap-3 mb-3">
  <div>
    <h2 class="m-0">Book Appointment</h2>
    <div class="text-secondary mt-1" style="opacity:.8">Enter the device details and choose a time.</div>
  </div>
  <a href="/appointments" class="btn app-btn app-btn-outline">Back</a>
</div>

<?php if (!empty($errors) && is_array($errors)): ?>
  <div class="alert alert-danger">
    <div class="fw-semibold mb-1">Please fix the following:</div>
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars((string)$e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-12 col-lg-7">
    <div class="card">
      <div class="card-body">
        <form method="POST" action="/appointments/create" enctype="multipart/form-data">
          <div class="row g-3">

            <div class="col-12">
              <label class="form-label">Service</label>
              <select id="service-select" class="form-select" name="service_id" required>
                <option value="" disabled <?= empty($old['service_id']) ? 'selected' : '' ?>>Select a service</option>
                <?php foreach ($services as $s): ?>
                  <?php
                    $sid = (string)($s['id'] ?? '');
                    $sname = (string)($s['name'] ?? 'Service');
                    $selected = ((string)($old['service_id'] ?? '') === $sid) ? 'selected' : '';
                  ?>
                  <option value="<?= htmlspecialchars($sid) ?>" <?= $selected ?>><?= htmlspecialchars($sname) ?></option>
                <?php endforeach; ?>
              </select>
              <div id="service-info" class="mt-2 p-2" style="border-radius:10px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);display:none"></div>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Device type</label>
              <input
                class="form-control"
                type="text"
                name="device_type"
                placeholder="e.g., Laptop, Phone, Console"
                value="<?= htmlspecialchars((string)($old['device_type'] ?? '')) ?>"
                required
              >
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Device model (optional)</label>
              <input
                class="form-control"
                type="text"
                name="device_model"
                placeholder="e.g., iPhone 13, Dell XPS 15"
                value="<?= htmlspecialchars((string)($old['device_model'] ?? '')) ?>"
              >
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Appointment time</label>
              <input
                class="form-control"
                type="datetime-local"
                name="appointment_time"
                value="<?= htmlspecialchars((string)($old['appointment_time'] ?? '')) ?>"
                required
              >
              <div class="form-text" style="opacity:.8">Pick a suitable date and time.</div>
            </div>

            <div class="col-12">
              <label class="form-label">Issue description</label>
              <textarea
                class="form-control"
                name="issue_text"
                rows="4"
                placeholder="Describe the problem briefly..."
                required
              ><?= htmlspecialchars((string)($old['issue_text'] ?? '')) ?></textarea>
              <div class="form-text" style="opacity:.8">Clear and short is better than long and vague.</div>
            </div>

            <div class="col-12">
              <label class="form-label">Device photo <span style="color:var(--muted)">(optional)</span></label>
              <input type="file" name="device_photo" class="form-control" accept="image/*">
              <div class="form-text" style="opacity:.8">Attach a photo of the damage — max 5 MB.</div>
            </div>

            <div class="col-12 d-grid d-sm-flex gap-2 mt-2">
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-calendar-plus me-1"></i>Book appointment
              </button>
              <a href="/appointments" class="btn app-btn app-btn-outline">Cancel</a>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="card">
      <div class="card-body">
        <div class="fw-semibold mb-3"><i class="bi bi-info-circle me-2" style="color:#60a5fa"></i>What happens next</div>
        <div class="d-flex flex-column gap-2 mb-3">
          <div class="d-flex gap-2 align-items-start">
            <span class="status-badge status-pending mt-1">pending</span>
            <span class="small" style="color:var(--muted)">Your request is saved and awaiting admin review.</span>
          </div>
          <div class="d-flex gap-2 align-items-start">
            <span class="status-badge status-approved mt-1">approved</span>
            <span class="small" style="color:var(--muted)">Admin approves and a technician is assigned.</span>
          </div>
          <div class="d-flex gap-2 align-items-start">
            <span class="status-badge status-in_progress mt-1">in progress</span>
            <span class="small" style="color:var(--muted)">Repair is underway. We'll update the status.</span>
          </div>
          <div class="d-flex gap-2 align-items-start">
            <span class="status-badge status-completed mt-1">completed</span>
            <span class="small" style="color:var(--muted)">Your device is ready for pickup.</span>
          </div>
        </div>

        <hr style="border-color:rgba(255,255,255,.10)">

        <div class="fw-semibold mb-2"><i class="bi bi-lightbulb me-2" style="color:var(--gold)"></i>Tips</div>
        <ul class="mb-0 small" style="color:var(--muted);line-height:1.7;padding-left:1.2rem">
          <li>Choose the correct service from the list.</li>
          <li>Describe the issue in one or two clear sentences.</li>
          <li>Pick a realistic time slot.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
window.servicesData = <?= json_encode(array_column($services, null, 'id'), JSON_HEX_TAG | JSON_HEX_APOS) ?>;
// Show service-info box when populated
document.addEventListener('DOMContentLoaded', () => {
  const info = document.getElementById('service-info');
  if (!info) return;
  const observer = new MutationObserver(() => {
    info.style.display = info.innerHTML.trim() ? '' : 'none';
  });
  observer.observe(info, { childList: true, subtree: true });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
