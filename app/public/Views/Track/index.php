<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Track Repair — Repair Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --gold: #d4a843;
      --panel-bg: #1c1f26;
      --border: rgba(255,255,255,.08);
    }
    body { background: #12151c; color: #e2e8f0; font-family: system-ui, -apple-system, sans-serif; }
    .brand { font-weight: 800; font-size: 1.15rem; letter-spacing: -.3px; color: var(--gold); }
    .track-card { background: var(--panel-bg); border: 1px solid var(--border); border-radius: 16px; }

    /* Stepper */
    .stepper { display: flex; align-items: flex-start; gap: 0; }
    .step-item { flex: 1; display: flex; flex-direction: column; align-items: center; position: relative; }
    .step-item:not(:last-child)::after {
      content: '';
      position: absolute;
      top: 18px;
      left: 50%;
      width: 100%;
      height: 2px;
      background: rgba(255,255,255,.12);
      z-index: 0;
    }
    .step-item.done::after, .step-item.active::after { background: #4ade80; }
    .step-dot {
      width: 36px; height: 36px; border-radius: 50%; border: 2px solid rgba(255,255,255,.15);
      background: #1e2330; display: flex; align-items: center; justify-content: center;
      font-size: 14px; color: rgba(255,255,255,.3); position: relative; z-index: 1;
      transition: all .3s;
    }
    .step-item.done .step-dot { background: #4ade80; border-color: #4ade80; color: #111; }
    .step-item.active .step-dot { background: #3b82f6; border-color: #3b82f6; color: #fff; box-shadow: 0 0 0 4px rgba(59,130,246,.25); }
    .step-label { font-size: 11px; color: rgba(255,255,255,.4); margin-top: 8px; text-align: center; line-height: 1.3; }
    .step-item.done .step-label { color: #4ade80; }
    .step-item.active .step-label { color: #60a5fa; font-weight: 600; }

    /* Status badge */
    .sbadge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
    .sbadge-pending     { background: rgba(251,191,36,.14); color: #fbbf24; border: 1px solid rgba(251,191,36,.3); }
    .sbadge-approved    { background: rgba(96,165,250,.14); color: #60a5fa; border: 1px solid rgba(96,165,250,.3); }
    .sbadge-in_progress { background: rgba(167,139,250,.14); color: #a78bfa; border: 1px solid rgba(167,139,250,.3); }
    .sbadge-ready       { background: rgba(74,222,128,.14);  color: #4ade80; border: 1px solid rgba(74,222,128,.3); }
    .sbadge-completed   { background: rgba(74,222,128,.14);  color: #4ade80; border: 1px solid rgba(74,222,128,.3); }
    .sbadge-rejected    { background: rgba(248,113,113,.14); color: #f87171; border: 1px solid rgba(248,113,113,.3); }
    .sbadge-cancelled   { background: rgba(248,113,113,.14); color: #f87171; border: 1px solid rgba(248,113,113,.3); }
  </style>
</head>
<body>
<?php
$status    = $appointment['status'] ?? 'pending';
$curStep   = $stepOrder[$status] ?? 0;
$isFail    = in_array($status, ['rejected', 'cancelled'], true);
$isReady   = in_array($status, ['ready', 'completed'], true);
$techFirst = $appointment['technician_name']
    ? explode(' ', trim($appointment['technician_name']))[0]
    : null;
?>

<nav class="py-3 px-4" style="border-bottom:1px solid rgba(255,255,255,.07); background:#12151c;">
  <div class="container d-flex align-items-center gap-2">
    <i class="bi bi-tools" style="color:var(--gold)"></i>
    <span class="brand">Repair Shop</span>
    <span class="ms-3 text-secondary small">Repair Tracker</span>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

      <h1 class="fw-bold mb-1" style="font-size:1.6rem;">Track Your Repair</h1>
      <p class="text-secondary mb-4 small">Live status update — no login required.</p>

      <?php if ($isFail): ?>
        <div class="alert d-flex align-items-center gap-3 mb-4" style="background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);border-radius:12px;color:#f87171;">
          <i class="bi bi-x-circle-fill fs-4"></i>
          <div>
            <div class="fw-semibold">Appointment was cancelled</div>
            <?php if (!empty($appointment['admin_note'])): ?>
              <div class="small mt-1" style="color:#fca5a5"><?= htmlspecialchars($appointment['admin_note']) ?></div>
            <?php endif; ?>
          </div>
        </div>
      <?php elseif ($isReady): ?>
        <div class="alert d-flex align-items-center gap-3 mb-4" style="background:rgba(74,222,128,.12);border:1px solid rgba(74,222,128,.3);border-radius:12px;color:#4ade80;">
          <i class="bi bi-check-circle-fill fs-4"></i>
          <div class="fw-semibold">Your device is ready! Come pick it up.</div>
        </div>
      <?php endif; ?>

      <div class="track-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="fw-semibold"><?= htmlspecialchars($appointment['service_name'] ?? 'Service') ?></div>
            <div class="small text-secondary mt-1">
              <?= htmlspecialchars($appointment['device_type'] ?? '') ?>
              <?php if (!empty($appointment['device_model'])): ?>
                &bull; <?= htmlspecialchars($appointment['device_model']) ?>
              <?php endif; ?>
            </div>
          </div>
          <span class="sbadge sbadge-<?= htmlspecialchars($status) ?>"><?= htmlspecialchars(str_replace('_', ' ', $status)) ?></span>
        </div>

        <?php if (!$isFail): ?>
          <div class="stepper mb-4 pt-2">
            <?php foreach ($stepLabels as $i => $label): ?>
              <?php
                $cls = '';
                if ($i < $curStep) $cls = 'done';
                elseif ($i === $curStep) $cls = 'active';
              ?>
              <div class="step-item <?= $cls ?>">
                <div class="step-dot">
                  <?php if ($i < $curStep): ?>
                    <i class="bi bi-check-lg"></i>
                  <?php elseif ($i === $curStep): ?>
                    <i class="bi bi-circle-fill" style="font-size:8px"></i>
                  <?php else: ?>
                    <span><?= $i + 1 ?></span>
                  <?php endif; ?>
                </div>
                <div class="step-label"><?= htmlspecialchars($label) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="row g-2" style="font-size:13px">
          <div class="col-6">
            <div class="text-secondary" style="font-size:11px;text-transform:uppercase;letter-spacing:.05em">Technician</div>
            <div class="mt-1">
              <?php if ($techFirst): ?>
                <i class="bi bi-person-fill me-1" style="color:var(--gold)"></i><?= htmlspecialchars($techFirst) ?>
              <?php else: ?>
                <span class="text-secondary">Being assigned…</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-6">
            <div class="text-secondary" style="font-size:11px;text-transform:uppercase;letter-spacing:.05em">Scheduled</div>
            <div class="mt-1"><i class="bi bi-calendar3 me-1 text-secondary"></i><?= htmlspecialchars($appointment['appointment_time'] ?? '') ?></div>
          </div>
        </div>

        <?php if (!empty($appointment['admin_note']) && !$isFail): ?>
          <div class="mt-3 p-3 rounded" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)">
            <div class="small text-secondary mb-1"><i class="bi bi-chat-square-text me-1"></i>Note from shop</div>
            <div class="small"><?= htmlspecialchars($appointment['admin_note']) ?></div>
          </div>
        <?php endif; ?>
      </div>

      <p class="text-center text-secondary small">
        <i class="bi bi-share me-1"></i>Share this page to let someone check your repair status.
      </p>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
