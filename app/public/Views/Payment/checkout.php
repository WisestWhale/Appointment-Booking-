<?php
ob_start();
?>

<div class="d-flex align-items-center gap-2 mb-4">
  <a href="/appointments" class="btn btn-sm app-btn app-btn-outline"><i class="bi bi-arrow-left"></i></a>
  <h1 class="mb-0 h5">Pay for Appointment #<?= (int)$appointment['id'] ?></h1>
</div>

<!-- TEST MODE BANNER -->
<div class="alert d-flex align-items-start gap-2 mb-4"
     style="background:rgba(251,191,36,.1);border:1px solid rgba(251,191,36,.35);color:#fbbf24;border-radius:10px">
  <i class="bi bi-lightning-charge-fill mt-1"></i>
  <div>
    <strong>Stripe Test Mode</strong> — no real charges.<br>
    <span class="small" style="color:var(--muted)">
      Use card <code style="color:#fbbf24">4242 4242 4242 4242</code>, any future expiry, any 3-digit CVC.
    </span>
  </div>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger mb-3"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-4">
  <!-- Order summary -->
  <div class="col-md-5 order-md-2">
    <div class="app-panel p-3" style="border:1px solid rgba(255,255,255,.08)">
      <div class="small fw-semibold mb-3" style="color:var(--muted);text-transform:uppercase;letter-spacing:.05em">Order Summary</div>
      <div class="d-flex justify-content-between mb-2">
        <span><?= htmlspecialchars($appointment['service_name'] ?? 'Service') ?></span>
        <span>$<?= $amountDisplay ?></span>
      </div>
      <div class="small mb-2" style="color:var(--muted)">
        <?= htmlspecialchars($appointment['device_type'] ?? '') ?>
        <?php if (!empty($appointment['device_model'])): ?> — <?= htmlspecialchars($appointment['device_model']) ?><?php endif; ?>
      </div>
      <hr style="border-color:rgba(255,255,255,.08)">
      <div class="d-flex justify-content-between fw-semibold">
        <span>Total</span>
        <span style="color:#60a5fa">$<?= $amountDisplay ?></span>
      </div>
    </div>
  </div>

  <!-- Card form -->
  <div class="col-md-7 order-md-1">
    <form method="post" action="/appointments/<?= (int)$appointment['id'] ?>/pay" autocomplete="off">
      <div class="mb-3">
        <label class="form-label small fw-semibold">Cardholder Name</label>
        <input type="text" name="cardholder" class="form-control app-input"
               placeholder="Jane Doe" required>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-semibold">Card Number</label>
        <div class="position-relative">
          <input type="text" name="card_number" class="form-control app-input"
                 placeholder="4242 4242 4242 4242"
                 maxlength="19"
                 inputmode="numeric"
                 id="cardNumberInput"
                 required>
          <i class="bi bi-credit-card position-absolute top-50 end-0 translate-middle-y me-3"
             style="color:var(--muted)"></i>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6">
          <label class="form-label small fw-semibold">Expiry</label>
          <input type="text" name="expiry" class="form-control app-input"
                 placeholder="MM / YY" maxlength="7" id="expiryInput" required>
        </div>
        <div class="col-6">
          <label class="form-label small fw-semibold">CVC</label>
          <input type="text" name="cvc" class="form-control app-input"
                 placeholder="123" maxlength="4" inputmode="numeric" required>
        </div>
      </div>

      <button type="submit" class="btn app-btn w-100" style="background:#635bff;border-color:#635bff;font-weight:600">
        <i class="bi bi-lock-fill me-2"></i>Pay $<?= $amountDisplay ?>
      </button>

      <p class="text-center small mt-3" style="color:var(--muted)">
        <i class="bi bi-shield-check me-1"></i>Payments are processed securely via Stripe (test mode)
      </p>
    </form>
  </div>
</div>

<script>
// Auto-format card number with spaces
document.getElementById('cardNumberInput').addEventListener('input', function(e) {
  let v = e.target.value.replace(/\D/g, '').substring(0, 16);
  e.target.value = v.replace(/(.{4})/g, '$1 ').trim();
});
// Auto-format expiry MM / YY
document.getElementById('expiryInput').addEventListener('input', function(e) {
  let v = e.target.value.replace(/\D/g, '').substring(0, 4);
  if (v.length >= 3) v = v.substring(0,2) + ' / ' + v.substring(2);
  e.target.value = v;
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
