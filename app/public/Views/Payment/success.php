<?php
ob_start();
?>

<div class="text-center py-5">
  <div class="mb-4" style="font-size:3.5rem;color:#4ade80">
    <i class="bi bi-check-circle-fill"></i>
  </div>
  <h2 class="fw-semibold mb-2">Payment Successful!</h2>
  <p class="mb-1" style="color:var(--muted)">Thank you for your payment.</p>

  <?php if ($payment): ?>
    <div class="mt-4 mb-4 d-inline-block text-start app-panel p-3"
         style="border:1px solid rgba(255,255,255,.08);min-width:280px">
      <div class="small fw-semibold mb-3" style="color:var(--muted);text-transform:uppercase;letter-spacing:.05em">Receipt</div>
      <div class="d-flex justify-content-between mb-2 small">
        <span style="color:var(--muted)">Appointment</span>
        <span>#<?= (int)$payment['appointment_id'] ?></span>
      </div>
      <div class="d-flex justify-content-between mb-2 small">
        <span style="color:var(--muted)">Service</span>
        <span><?= htmlspecialchars($payment['service_name']) ?></span>
      </div>
      <div class="d-flex justify-content-between mb-2 small">
        <span style="color:var(--muted)">Amount</span>
        <span>$<?= number_format((float)$payment['amount'], 2) ?></span>
      </div>
      <hr style="border-color:rgba(255,255,255,.08)">
      <div class="d-flex justify-content-between small">
        <span style="color:var(--muted)">Charge ID</span>
        <code style="font-size:.75rem;color:#60a5fa"><?= htmlspecialchars($payment['charge_id']) ?></code>
      </div>
    </div>
    <p class="small mb-4" style="color:var(--muted)">
      <i class="bi bi-lightning-charge me-1" style="color:#fbbf24"></i>This was a <strong style="color:#fbbf24">test</strong> transaction — no real charge was made.
    </p>
  <?php endif; ?>

  <a href="/appointments" class="btn app-btn">Back to Appointments</a>
  <?php if ($payment): ?>
    <a href="/payments/<?= urlencode($payment['charge_id']) ?>/invoice" target="_blank" class="btn app-btn app-btn-outline ms-2">
      <i class="bi bi-file-earmark-text me-1"></i>Invoice
    </a>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
