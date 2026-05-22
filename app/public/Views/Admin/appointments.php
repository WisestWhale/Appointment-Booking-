<?php
$role   = $_SESSION['user']['role'] ?? 'client';
$userId = (int)($_SESSION['user']['id'] ?? 0);

$stepOrder  = ['pending' => 0, 'approved' => 1, 'in_progress' => 2, 'ready' => 3, 'completed' => 4];
$stepLabels = ['Pending', 'Approved', 'In Progress', 'Ready', 'Done'];

ob_start();
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="mb-0"><?= $role === 'admin' ? 'All Appointments' : 'Work Queue' ?></h1>
  <?php if ($role === 'admin'): ?>
    <a href="/admin/appointments/export" class="btn btn-sm app-btn app-btn-outline">
      <i class="bi bi-download me-1"></i>Export CSV
    </a>
  <?php endif; ?>
</div>

<!-- Status filter tabs -->
<div class="d-flex gap-2 flex-wrap mb-3" id="status-tabs">
  <button class="status-tab active" data-filter="all">All</button>
  <button class="status-tab" data-filter="pending">Pending</button>
  <button class="status-tab" data-filter="approved">Approved</button>
  <button class="status-tab" data-filter="in_progress">In Progress</button>
  <button class="status-tab" data-filter="completed">Completed</button>
  <button class="status-tab" data-filter="rejected">Rejected</button>
</div>

<!-- Search -->
<div class="mb-3 search-wrap">
  <i class="bi bi-search"></i>
  <input id="table-search" type="search" class="form-control form-control-sm" placeholder="Search…">
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead>
          <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
            <th class="ps-3" style="width:3rem">#</th>
            <th>Customer</th>
            <th>Service</th>
            <th>Device</th>
            <th>Status</th>
            <th>Assigned</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($appointments as $a): ?>
          <?php
            $status  = $a['status'] ?? 'pending';
            $isFail  = in_array($status, ['rejected', 'cancelled'], true);
            $curStep = $stepOrder[$status] ?? 0;
          ?>
          <tr class="appt-row"
              data-status="<?= htmlspecialchars($status) ?>"
              data-id="<?= (int)$a['id'] ?>"
              data-service="<?= htmlspecialchars($a['service_name'] ?? '') ?>"
              data-device-type="<?= htmlspecialchars($a['device_type'] ?? '') ?>"
              data-device-model="<?= htmlspecialchars($a['device_model'] ?? '') ?>"
              data-issue="<?= htmlspecialchars($a['issue_text'] ?? '') ?>"
              data-tech="<?= htmlspecialchars($a['technician_name'] ?? '') ?>"
              data-time="<?= htmlspecialchars($a['appointment_time'] ?? '') ?>"
              data-note="<?= htmlspecialchars($a['admin_note'] ?? '') ?>"
              data-customer="<?= htmlspecialchars($a['customer_name'] ?? '') ?>">
            <td class="ps-3 text-muted small"><?= (int)$a['id'] ?></td>
            <td>
              <div class="small fw-semibold"><?= htmlspecialchars($a['customer_name']) ?></div>
              <div class="small" style="color:var(--muted)"><?= htmlspecialchars($a['customer_email'] ?? '') ?></div>
            </td>
            <td class="small"><?= htmlspecialchars($a['service_name']) ?></td>
            <td class="small"><?= htmlspecialchars($a['device_type']) ?></td>
            <td>
              <span class="status-badge status-<?= htmlspecialchars($status) ?>"><?= htmlspecialchars($status) ?></span>
              <?php if (!$isFail): ?>
                <div class="status-steps">
                  <?php for ($i = 0; $i < 5; $i++):
                    $cls = $i < $curStep ? 'done' : ($i === $curStep ? 'active' : '');
                  ?>
                    <div class="step-dot <?= $cls ?>" title="<?= $stepLabels[$i] ?>"></div>
                  <?php endfor; ?>
                </div>
              <?php endif; ?>
            </td>
            <td class="small"><?= htmlspecialchars($a['technician_name'] ?? '—') ?></td>
            <td>
              <div class="d-flex flex-wrap gap-1">

                <?php if ($role === 'admin'): ?>
                  <form method="post" action="/admin/appointments/<?= (int)$a['id'] ?>/approve">
                    <button class="btn btn-sm" title="Approve"
                            style="background:rgba(74,222,128,.14);color:#4ade80;border:1px solid rgba(74,222,128,.3)">
                      <i class="bi bi-check-lg"></i>
                    </button>
                  </form>
                  <form method="post" action="/admin/appointments/<?= (int)$a['id'] ?>/reject" class="d-flex gap-1">
                    <input name="note" class="form-control form-control-sm" placeholder="Reject note" style="width:120px">
                    <button class="btn btn-sm" title="Reject"
                            style="background:rgba(248,113,113,.14);color:#f87171;border:1px solid rgba(248,113,113,.3)">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  </form>
                <?php endif; ?>

                <?php if ($role === 'technician' && empty($a['technician_id'])): ?>
                  <form method="post" action="/admin/appointments/<?= (int)$a['id'] ?>/take">
                    <button class="btn btn-sm btn-primary">
                      <i class="bi bi-hand-index me-1"></i>Take
                    </button>
                  </form>
                <?php endif; ?>

                <?php if ($role !== 'client'): ?>
                  <form method="post" action="/admin/appointments/<?= (int)$a['id'] ?>/status" class="d-flex gap-1">
                    <select name="status" class="form-select form-select-sm" style="width:130px">
                      <?php foreach (['pending','approved','in_progress','ready','completed','rejected'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= $status === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm btn-primary" title="Update status">
                      <i class="bi bi-arrow-repeat"></i>
                    </button>
                  </form>
                <?php endif; ?>

                <?php if (!$isFail): ?>
                  <a class="btn btn-sm app-btn app-btn-outline" href="/appointments/<?= (int)$a['id'] ?>/thread" title="Messages">
                    <i class="bi bi-chat-dots"></i>
                  </a>
                <?php endif; ?>

              </div>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (empty($appointments)): ?>
          <tr>
            <td colspan="7" class="text-center py-5">
              <i class="bi bi-inbox d-block mb-2" style="font-size:2rem;color:var(--muted)"></i>
              <div class="text-muted">No appointments found.</div>
            </td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Appointment detail modal -->
<div class="modal fade app-modal" id="apptDetailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="border-color:rgba(255,255,255,.08)">
        <h6 class="modal-title fw-semibold"><i class="bi bi-calendar-check me-2" style="color:#60a5fa"></i>Appointment Details</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="apptDetailBody"></div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
