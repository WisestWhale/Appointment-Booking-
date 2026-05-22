<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="mb-1">Services</h1>
    <div class="small" style="color:var(--muted)">Manage the repair services offered.</div>
  </div>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addServiceModal">
    <i class="bi bi-plus-lg me-1"></i>Add Service
  </button>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead>
          <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
            <th class="ps-3">#</th>
            <th>Name</th>
            <th>Description</th>
            <th>Est. Time</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($services as $s): ?>
          <tr>
            <td class="ps-3 text-muted small"><?= (int)$s['id'] ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($s['name']) ?></td>
            <td class="small" style="color:var(--muted);max-width:280px">
              <?= htmlspecialchars($s['description'] ?? '') ?>
            </td>
            <td class="small">
              <?= $s['estimated_minutes'] ? htmlspecialchars($s['estimated_minutes']) . ' min' : '—' ?>
            </td>
            <td>
              <?php if ($s['active']): ?>
                <span class="status-badge status-approved">Active</span>
              <?php else: ?>
                <span class="status-badge status-rejected">Inactive</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="d-flex gap-1">
                <!-- Edit -->
                <button class="btn btn-sm app-btn app-btn-outline"
                        onclick="openEdit(<?= (int)$s['id'] ?>, <?= htmlspecialchars(json_encode($s['name']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($s['description'] ?? ''), ENT_QUOTES) ?>, <?= (int)($s['estimated_minutes'] ?? 0) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <!-- Toggle active -->
                <form method="post" action="/admin/services/<?= (int)$s['id'] ?>/toggle">
                  <button class="btn btn-sm" title="<?= $s['active'] ? 'Deactivate' : 'Activate' ?>"
                          style="<?= $s['active'] ? 'background:rgba(248,113,113,.12);color:#f87171;border:1px solid rgba(248,113,113,.28)' : 'background:rgba(74,222,128,.12);color:#4ade80;border:1px solid rgba(74,222,128,.28)' ?>">
                    <i class="bi <?= $s['active'] ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (empty($services)): ?>
          <tr>
            <td colspan="6" class="text-center py-5">
              <i class="bi bi-wrench-adjustable d-block mb-2" style="font-size:2rem;color:var(--muted)"></i>
              <div class="text-muted">No services yet.</div>
            </td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Service Modal -->
<div class="modal fade app-modal" id="addServiceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="border-color:rgba(255,255,255,.08)">
        <h6 class="modal-title fw-semibold"><i class="bi bi-plus-circle me-2" style="color:#4ade80"></i>Add Service</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/admin/services/create">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Name <span style="color:#f87171">*</span></label>
              <input class="form-control" type="text" name="name" placeholder="e.g., Battery Replacement" required>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="3" placeholder="Brief description of the service…"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Estimated minutes</label>
              <input class="form-control" type="number" name="estimated_minutes" placeholder="e.g., 60" min="1" max="999">
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
              <button type="button" class="btn btn-sm app-btn app-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Create
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Edit Service Modal -->
<div class="modal fade app-modal" id="editServiceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="border-color:rgba(255,255,255,.08)">
        <h6 class="modal-title fw-semibold"><i class="bi bi-pencil me-2" style="color:#60a5fa"></i>Edit Service</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="editServiceForm" method="POST" action="">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Name <span style="color:#f87171">*</span></label>
              <input class="form-control" type="text" name="name" id="editName" required>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" id="editDesc" rows="3"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Estimated minutes</label>
              <input class="form-control" type="number" name="estimated_minutes" id="editMinutes" min="1" max="999">
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
              <button type="button" class="btn btn-sm app-btn app-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-check-lg me-1"></i>Save
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function openEdit(id, name, desc, minutes) {
  document.getElementById('editServiceForm').action = '/admin/services/' + id;
  document.getElementById('editName').value    = name;
  document.getElementById('editDesc').value    = desc;
  document.getElementById('editMinutes').value = minutes || '';
  new bootstrap.Modal(document.getElementById('editServiceModal')).show();
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
