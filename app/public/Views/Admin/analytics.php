<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="mb-1">Analytics</h1>
    <div class="small" style="color:var(--muted)">Overview of all appointment data.</div>
  </div>
</div>

<!-- Summary stat cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,var(--gold),transparent 70%)"></div>
      <div class="stat-icon" style="color:var(--gold)"><i class="bi bi-calendar-check"></i></div>
      <div class="stat-number" data-counter="<?= $total ?>"><?= $total ?></div>
      <div class="stat-label">Total</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#60a5fa,transparent 70%)"></div>
      <div class="stat-icon" style="color:#60a5fa"><i class="bi bi-calendar-week"></i></div>
      <div class="stat-number" data-counter="<?= $thisWeek ?>"><?= $thisWeek ?></div>
      <div class="stat-label">This Week</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#4ade80,transparent 70%)"></div>
      <div class="stat-icon" style="color:#4ade80"><i class="bi bi-check-circle"></i></div>
      <div class="stat-number" data-counter="<?= $rate ?>"><?= $rate ?></div>
      <div class="stat-label">Completion %</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#60a5fa,transparent 70%)"></div>
      <div class="stat-icon" style="color:#60a5fa"><i class="bi bi-tools"></i></div>
      <div class="stat-number" data-counter="<?= $active ?>"><?= $active ?></div>
      <div class="stat-label">Active Now</div>
    </div>
  </div>
</div>

<!-- Charts row -->
<div class="row g-4 mb-4">

  <!-- Donut: by status -->
  <div class="col-12 col-lg-5">
    <div class="card h-100">
      <div class="card-body">
        <div class="fw-semibold mb-3"><i class="bi bi-pie-chart me-2" style="color:var(--gold)"></i>By Status</div>
        <div style="max-width:240px;margin:0 auto">
          <canvas id="statusChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Bar: by service -->
  <div class="col-12 col-lg-7">
    <div class="card h-100">
      <div class="card-body">
        <div class="fw-semibold mb-3"><i class="bi bi-bar-chart me-2" style="color:#60a5fa"></i>By Service</div>
        <canvas id="serviceChart" style="max-height:220px"></canvas>
      </div>
    </div>
  </div>

</div>

<!-- Line chart: daily bookings -->
<div class="card mb-4">
  <div class="card-body">
    <div class="fw-semibold mb-3"><i class="bi bi-graph-up me-2" style="color:#4ade80"></i>Daily Bookings — Last 14 Days</div>
    <canvas id="dailyChart" style="max-height:200px"></canvas>
  </div>
</div>

<!-- Bottom breakdown table -->
<div class="card">
  <div class="card-body">
    <div class="fw-semibold mb-3"><i class="bi bi-list-columns me-2" style="color:var(--muted)"></i>Status Breakdown</div>
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead>
          <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
            <th>Status</th>
            <th>Count</th>
            <th style="width:40%">Share</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $statusColors = [
            'pending'     => '#fbbf24',
            'approved'    => '#4ade80',
            'in_progress' => '#60a5fa',
            'ready'       => '#a78bfa',
            'completed'   => '#9ca3af',
            'rejected'    => '#f87171',
          ];
          arsort($statusCounts);
          foreach ($statusCounts as $s => $cnt):
            $pct = $total > 0 ? round($cnt / $total * 100) : 0;
            $color = $statusColors[$s] ?? '#888';
          ?>
          <tr>
            <td><span class="status-badge status-<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></span></td>
            <td class="fw-semibold"><?= $cnt ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="flex:1;height:6px;border-radius:3px;background:rgba(255,255,255,.08)">
                  <div style="width:<?= $pct ?>%;height:100%;border-radius:3px;background:<?= $color ?>"></div>
                </div>
                <div class="small" style="color:var(--muted);width:2.5rem"><?= $pct ?>%</div>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color          = 'rgba(255,255,255,.6)';
Chart.defaults.borderColor    = 'rgba(255,255,255,.07)';
Chart.defaults.font.family    = 'ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial';

// ── Status donut ──────────────────────────────────────────────────────────────
const statusData = <?= json_encode(array_values($statusCounts)) ?>;
const statusLabels = <?= json_encode(array_keys($statusCounts)) ?>;
const statusColors = { pending:'#fbbf24', approved:'#4ade80', in_progress:'#60a5fa', ready:'#a78bfa', completed:'#9ca3af', rejected:'#f87171' };
const statusBg = statusLabels.map(l => statusColors[l] || '#888');

new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: statusLabels,
    datasets: [{ data: statusData, backgroundColor: statusBg, borderWidth: 2, borderColor: '#141a24', hoverOffset: 6 }]
  },
  options: {
    cutout: '68%',
    plugins: {
      legend: { position: 'bottom', labels: { padding: 14, boxWidth: 12, color: 'rgba(255,255,255,.65)' } },
      tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw}` } }
    }
  }
});

// ── By-service bar ────────────────────────────────────────────────────────────
const svcLabels = <?= json_encode(array_column($bySvc, 'name')) ?>;
const svcCounts = <?= json_encode(array_map(fn($r) => (int)$r['cnt'], $bySvc)) ?>;

new Chart(document.getElementById('serviceChart'), {
  type: 'bar',
  data: {
    labels: svcLabels,
    datasets: [{
      label: 'Appointments',
      data: svcCounts,
      backgroundColor: 'rgba(96,165,250,.55)',
      borderColor: 'rgba(96,165,250,.9)',
      borderWidth: 1,
      borderRadius: 6,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(255,255,255,.06)' } },
      x: { grid: { display: false } }
    }
  }
});

// ── Daily line chart ──────────────────────────────────────────────────────────
const dailyData  = <?= json_encode(array_values($daily)) ?>;
const dailyLabels = <?= json_encode(array_map(fn($d) => date('M j', strtotime($d)), array_keys($daily))) ?>;

new Chart(document.getElementById('dailyChart'), {
  type: 'line',
  data: {
    labels: dailyLabels,
    datasets: [{
      label: 'Bookings',
      data: dailyData,
      borderColor: '#4ade80',
      backgroundColor: 'rgba(74,222,128,.10)',
      borderWidth: 2,
      pointBackgroundColor: '#4ade80',
      pointRadius: 3,
      pointHoverRadius: 5,
      fill: true,
      tension: 0.4,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(255,255,255,.06)' } },
      x: { grid: { display: false } }
    }
  }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
