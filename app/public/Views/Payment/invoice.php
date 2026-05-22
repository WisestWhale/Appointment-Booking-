<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Invoice <?= htmlspecialchars($payment['charge_id'] ?? '') ?> — Repair Shop</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Helvetica Neue', Arial, sans-serif; background: #fff; color: #111; font-size: 14px; line-height: 1.6; }
    .page { max-width: 720px; margin: 0 auto; padding: 48px 40px; }

    /* Header */
    .inv-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #111; padding-bottom: 24px; margin-bottom: 32px; }
    .brand-name { font-size: 26px; font-weight: 800; letter-spacing: -0.5px; }
    .brand-tagline { color: #666; font-size: 12px; margin-top: 4px; }
    .inv-meta { text-align: right; }
    .inv-meta h2 { font-size: 22px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; }
    .inv-meta .charge-id { font-size: 11px; color: #888; margin-top: 4px; font-family: monospace; }
    .inv-meta .inv-date { font-size: 12px; color: #555; margin-top: 6px; }

    /* Bill To */
    .bill-section { margin-bottom: 32px; }
    .bill-section h3 { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #888; margin-bottom: 8px; }
    .bill-section p { font-size: 14px; color: #111; }

    /* Table */
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    thead tr { background: #f5f5f5; }
    th { padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: .06em; color: #555; border-bottom: 1px solid #ddd; }
    td { padding: 12px 12px; border-bottom: 1px solid #eee; }
    th:last-child, td:last-child { text-align: right; }
    th:nth-child(2), td:nth-child(2) { text-align: center; }

    /* Totals */
    .totals { display: flex; justify-content: flex-end; margin-bottom: 32px; }
    .totals-box { min-width: 240px; }
    .totals-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; color: #444; border-bottom: 1px solid #eee; }
    .totals-row:last-child { border-bottom: none; padding-top: 12px; font-size: 16px; font-weight: 700; color: #111; }

    /* Footer */
    .inv-footer { border-top: 1px solid #ddd; padding-top: 20px; text-align: center; font-size: 11px; color: #999; }
    .test-badge { display: inline-block; background: #fff3cd; color: #856404; border: 1px solid #ffc107; border-radius: 4px; padding: 3px 10px; font-size: 11px; font-weight: 600; margin-bottom: 8px; }

    /* Print button */
    .no-print { text-align: center; margin-bottom: 32px; }
    .btn-print { display: inline-block; padding: 10px 28px; background: #111; color: #fff; border: none; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; }
    .btn-print:hover { background: #333; }

    @media print {
      .no-print { display: none; }
      body { background: #fff; }
      .page { padding: 24px; }
    }
  </style>
</head>
<body>
<div class="page">

  <div class="no-print">
    <button class="btn-print" onclick="window.print()">&#128438; Print / Save as PDF</button>
  </div>

  <div class="inv-header">
    <div>
      <div class="brand-name">Repair Shop</div>
      <div class="brand-tagline">Professional Device Repair Services</div>
    </div>
    <div class="inv-meta">
      <h2>Invoice</h2>
      <div class="charge-id"><?= htmlspecialchars($payment['charge_id'] ?? '') ?></div>
      <div class="inv-date">Date: <?= htmlspecialchars($payment['paid_at'] ?? '') ?></div>
    </div>
  </div>

  <div class="bill-section">
    <h3>Bill To</h3>
    <p><strong><?= htmlspecialchars($payment['customer_name'] ?? '') ?></strong></p>
    <p><?= htmlspecialchars($payment['customer_email'] ?? '') ?></p>
  </div>

  <table>
    <thead>
      <tr>
        <th>Service</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><?= htmlspecialchars($payment['service_name'] ?? '') ?></td>
        <td>1</td>
        <td>$<?= number_format((float)($payment['amount'] ?? 0), 2) ?></td>
        <td>$<?= number_format((float)($payment['amount'] ?? 0), 2) ?></td>
      </tr>
    </tbody>
  </table>

  <div class="totals">
    <div class="totals-box">
      <div class="totals-row">
        <span>Subtotal</span>
        <span>$<?= number_format((float)($payment['amount'] ?? 0), 2) ?></span>
      </div>
      <div class="totals-row">
        <span>Tax (0%)</span>
        <span>$0.00</span>
      </div>
      <div class="totals-row">
        <span>Total</span>
        <span>$<?= number_format((float)($payment['amount'] ?? 0), 2) ?></span>
      </div>
    </div>
  </div>

  <div class="inv-footer">
    <div class="test-badge">TEST MODE</div>
    <p>Test Mode &mdash; No real charge was made. This invoice is for demonstration purposes only.</p>
    <p style="margin-top:6px">Card ending in <?= htmlspecialchars($payment['card_last4'] ?? '????') ?> &bull; Appointment #<?= (int)($payment['appointment_id'] ?? 0) ?></p>
  </div>

</div>
</body>
</html>
