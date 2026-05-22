<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="mb-1">Dashboard</h1>
    <div class="small" style="color:var(--muted)">
      Welcome back, <strong><?= htmlspecialchars($user['name'] ?? $user['email'] ?? '') ?></strong>
      &middot; <span class="text-capitalize"><?= htmlspecialchars($role) ?></span>
    </div>
  </div>
</div>

<?php if ($role === 'admin'): ?>

  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,var(--gold),transparent 70%)"></div>
        <div class="stat-icon" style="color:var(--gold)"><i class="bi bi-calendar-check"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['total'] ?? 0) ?>">0</div>
        <div class="stat-label">Total</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#fbbf24,transparent 70%)"></div>
        <div class="stat-icon" style="color:#fbbf24"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['pending'] ?? 0) ?>">0</div>
        <div class="stat-label">Pending</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#60a5fa,transparent 70%)"></div>
        <div class="stat-icon" style="color:#60a5fa"><i class="bi bi-tools"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['in_progress'] ?? 0) ?>">0</div>
        <div class="stat-label">In Progress</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#4ade80,transparent 70%)"></div>
        <div class="stat-icon" style="color:#4ade80"><i class="bi bi-check-circle"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['completed'] ?? 0) ?>">0</div>
        <div class="stat-label">Completed</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#a78bfa,transparent 70%)"></div>
        <div class="stat-icon" style="color:#a78bfa"><i class="bi bi-credit-card"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['payments_count'] ?? 0) ?>">0</div>
        <div class="stat-label" style="white-space:nowrap">
          Paid &nbsp;<span style="color:#4ade80;font-size:.68rem">$<?= number_format((float)($stats['payments_total'] ?? 0), 2) ?></span>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:#60a5fa"><i class="bi bi-calendar2-week"></i></div>
        <div class="action-card-title">All Appointments</div>
        <div class="action-card-text">Approve, reject, assign technicians and update statuses.</div>
        <a class="btn btn-primary btn-sm" href="/admin/appointments">Manage</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:var(--gold)"><i class="bi bi-people"></i></div>
        <div class="action-card-title">Manage Users</div>
        <div class="action-card-text">Create employee accounts and manage roles.</div>
        <a class="btn btn-primary btn-sm" href="/admin/users">Open</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:#4ade80"><i class="bi bi-bar-chart-line"></i></div>
        <div class="action-card-title">Analytics</div>
        <div class="action-card-text">Charts and stats across all appointments.</div>
        <a class="btn btn-primary btn-sm" href="/admin/analytics">View</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:#a78bfa"><i class="bi bi-wrench-adjustable"></i></div>
        <div class="action-card-title">Services</div>
        <div class="action-card-text">Add, edit and toggle repair services.</div>
        <a class="btn btn-primary btn-sm" href="/admin/services">Manage</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:#a78bfa"><i class="bi bi-credit-card"></i></div>
        <div class="action-card-title">Payments</div>
        <div class="action-card-text">View all customer payments and transaction history.</div>
        <a class="btn btn-primary btn-sm" href="/admin/payments">View</a>
      </div>
    </div>
  </div>

<?php elseif ($role === 'technician'): ?>

  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#60a5fa,transparent 70%)"></div>
        <div class="stat-icon" style="color:#60a5fa"><i class="bi bi-tools"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['tech_active'] ?? 0) ?>">0</div>
        <div class="stat-label">Active Jobs</div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#fbbf24,transparent 70%)"></div>
        <div class="stat-icon" style="color:#fbbf24"><i class="bi bi-inbox"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['unassigned'] ?? 0) ?>">0</div>
        <div class="stat-label">Unassigned</div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#4ade80,transparent 70%)"></div>
        <div class="stat-icon" style="color:#4ade80"><i class="bi bi-check-circle"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['tech_completed'] ?? 0) ?>">0</div>
        <div class="stat-label">Completed</div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:#60a5fa"><i class="bi bi-list-task"></i></div>
        <div class="action-card-title">Work Queue</div>
        <div class="action-card-text">View unassigned jobs, claim work and update statuses.</div>
        <a class="btn btn-primary btn-sm" href="/admin/appointments">Open Queue</a>
      </div>
    </div>
  </div>

<?php else: /* client */ ?>

  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,var(--gold),transparent 70%)"></div>
        <div class="stat-icon" style="color:var(--gold)"><i class="bi bi-calendar-check"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['client_total'] ?? 0) ?>">0</div>
        <div class="stat-label">Total Bookings</div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#fbbf24,transparent 70%)"></div>
        <div class="stat-icon" style="color:#fbbf24"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['client_pending'] ?? 0) ?>">0</div>
        <div class="stat-label">Pending</div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
      <div class="stat-card">
        <div class="stat-card-glow" style="background:radial-gradient(circle at 30% 50%,#60a5fa,transparent 70%)"></div>
        <div class="stat-icon" style="color:#60a5fa"><i class="bi bi-tools"></i></div>
        <div class="stat-number" data-counter="<?= (int)($stats['client_active'] ?? 0) ?>">0</div>
        <div class="stat-label">Active</div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:#60a5fa"><i class="bi bi-calendar2-week"></i></div>
        <div class="action-card-title">My Appointments</div>
        <div class="action-card-text">View and track your repair appointments.</div>
        <a class="btn btn-primary btn-sm" href="/appointments">View All</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="action-card">
        <div class="action-card-icon" style="color:var(--gold)"><i class="bi bi-plus-circle"></i></div>
        <div class="action-card-title">Book Appointment</div>
        <div class="action-card-text">Create a new repair booking.</div>
        <a class="btn btn-primary btn-sm" href="/appointments/create">Book Now</a>
      </div>
    </div>
  </div>

<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
