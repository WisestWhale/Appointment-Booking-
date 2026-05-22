<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <h1 class="mb-0">Payments</h1>
  <span class="badge" style="background:rgba(251,191,36,.15);color:#fbbf24;border:1px solid rgba(251,191,36,.3);font-size:.75rem;padding:.4em .85em;border-radius:20px">
    <i class="bi bi-lightning-charge me-1"></i>Stripe Test Mode
  </span>
</div>

<!-- Summary stat -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#a78bfa,transparent 70%)"></div>
      <div class="stat-icon" style="color:#a78bfa"><i class="bi bi-credit-card"></i></div>
      <div class="stat-number"><?= count($payments) ?></div>
      <div class="stat-label">Transactions</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#4ade80,transparent 70%)"></div>
      <div class="stat-icon" style="color:#4ade80"><i class="bi bi-cash-stack"></i></div>
      <div class="stat-number">$<?= number_format($total, 2) ?></div>
      <div class="stat-label">Total Revenue</div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead>
          <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
            <th class="ps-3">Charge ID</th>
            <th>Customer</th>
            <th>Service</th>
            <th>Appt #</th>
            <th>Amount</th>
            <th>Card</th>
            <th>Paid At</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($payments as $p): ?>
            <tr>
              <td class="ps-3">
                <code style="font-size:.75rem;color:#a78bfa"><?= htmlspecialchars($p['charge_id']) ?></code>
              </td>
              <td>
                <div class="small fw-semibold"><?= htmlspecialchars($p['customer_name']) ?></div>
                <div class="small" style="color:var(--muted)"><?= htmlspecialchars($p['customer_email']) ?></div>
              </td>
              <td class="small"><?= htmlspecialchars($p['service_name']) ?></td>
              <td class="small text-muted">#<?= (int)$p['appointment_id'] ?></td>
              <td>
                <span class="fw-semibold" style="color:#4ade80">$<?= number_format((float)$p['amount'], 2) ?></span>
              </td>
              <td class="small" style="color:var(--muted)">•••• <?= htmlspecialchars($p['card_last4']) ?></td>
              <td class="small" style="color:var(--muted)"><?= htmlspecialchars($p['paid_at']) ?></td>
            </tr>
          <?php endforeach; ?>

          <?php if (empty($payments)): ?>
            <tr>
              <td colspan="7" class="text-center py-5">
                <i class="bi bi-credit-card d-block mb-2" style="font-size:2rem;color:var(--muted)"></i>
                <div class="text-muted">No payments yet.</div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
