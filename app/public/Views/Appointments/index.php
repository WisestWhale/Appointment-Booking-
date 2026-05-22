<?php
$stepOrder  = ['pending' => 0, 'approved' => 1, 'in_progress' => 2, 'ready' => 3, 'completed' => 4];
$stepLabels = ['Pending', 'Approved', 'In Progress', 'Ready', 'Done'];

ob_start();
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="mb-0">My Appointments</h1>
  <a class="btn btn-primary btn-sm" href="/appointments/create">
    <i class="bi bi-plus-lg me-1"></i>Book
  </a>
</div>

<!-- Status filter tabs -->
<div class="d-flex gap-2 flex-wrap mb-3" id="status-tabs">
  <button class="status-tab active" data-filter="all">All</button>
  <button class="status-tab" data-filter="pending">Pending</button>
  <button class="status-tab" data-filter="approved">Approved</button>
  <button class="status-tab" data-filter="in_progress">In Progress</button>
  <button class="status-tab" data-filter="completed">Completed</button>
  <button class="status-tab" data-filter="rejected">Cancelled</button>
</div>

<!-- Search -->
<div class="mb-3 search-wrap">
  <i class="bi bi-search"></i>
  <input id="table-search" type="search" class="form-control form-control-sm" placeholder="Search appointments…">
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead>
          <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
            <th class="ps-3" style="width:3rem">#</th>
            <th>Service</th>
            <th>Device</th>
            <th>Status</th>
            <th>Technician</th>
            <th>Scheduled</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach (($appointments ?? []) as $a): ?>
          <?php
            $status   = $a['status'] ?? 'pending';
            $canChange = in_array($status, ['pending','approved'], true);
            $isFail    = in_array($status, ['rejected','cancelled'], true);
            $curStep   = $stepOrder[$status] ?? 0;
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
              data-note="<?= htmlspecialchars($a['admin_note'] ?? '') ?>">
            <td class="ps-3 text-muted small"><?= (int)$a['id'] ?></td>
            <td><?= htmlspecialchars($a['service_name'] ?? '') ?></td>
            <td>
              <div><?= htmlspecialchars($a['device_type'] ?? '') ?></div>
              <?php if (!empty($a['device_model'])): ?>
                <div class="small" style="color:var(--muted)"><?= htmlspecialchars($a['device_model']) ?></div>
              <?php endif; ?>
            </td>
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
            <td class="small"><?= htmlspecialchars($a['technician_name'] ?? 'Not assigned') ?></td>
            <td class="small"><?= htmlspecialchars($a['appointment_time'] ?? '') ?></td>
            <td>
              <div class="d-flex flex-wrap gap-1">
                <?php if ($canChange): ?>
                  <a class="btn btn-sm app-btn app-btn-outline" href="/appointments/<?= (int)$a['id'] ?>/reschedule">
                    <i class="bi bi-calendar-event"></i>
                  </a>
                  <form method="post" action="/appointments/<?= (int)$a['id'] ?>/cancel" class="js-confirm-cancel">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i></button>
                  </form>
                <?php elseif ($status === 'completed'): ?>
                  <?php if (in_array((int)$a['id'], $paidIds ?? [], true)): ?>
                    <span class="status-badge" style="background:rgba(74,222,128,.14);color:#4ade80;border:1px solid rgba(74,222,128,.28)">
                      <i class="bi bi-check-circle me-1"></i>Paid
                    </span>
                  <?php else: ?>
                    <a class="btn btn-sm" href="/appointments/<?= (int)$a['id'] ?>/pay"
                       style="background:#635bff;color:#fff;border-color:#635bff">
                      <i class="bi bi-credit-card me-1"></i>Pay
                    </a>
                  <?php endif; ?>
                <?php endif; ?>

                <?php if (!$isFail && !empty($a['tracking_token'])): ?>
                  <a class="btn btn-sm app-btn app-btn-outline" href="/track/<?= htmlspecialchars($a['tracking_token']) ?>" target="_blank" title="Track status">
                    <i class="bi bi-qr-code"></i>
                  </a>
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
              <i class="bi bi-calendar-x d-block mb-2" style="font-size:2rem;color:var(--muted)"></i>
              <div class="text-muted">No appointments yet.</div>
              <a href="/appointments/create" class="btn btn-primary btn-sm mt-3">Book your first</a>
            </td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Cancel confirmation modal -->
<div class="modal fade app-modal" id="confirmCancelModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center p-4">
        <i class="bi bi-exclamation-triangle d-block mb-3" style="font-size:2rem;color:#fbbf24"></i>
        <div class="fw-semibold mb-1">Cancel this appointment?</div>
        <div class="small mb-4" style="color:var(--muted)">This action cannot be undone.</div>
        <div class="d-flex gap-2 justify-content-center">
          <button class="btn btn-sm app-btn app-btn-outline" data-bs-dismiss="modal">Keep it</button>
          <button class="btn btn-sm btn-danger" id="confirmCancelBtn">Yes, cancel</button>
        </div>
      </div>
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
