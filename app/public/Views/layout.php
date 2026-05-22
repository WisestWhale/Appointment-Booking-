<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <title>Repair App</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="/assets/app.css" rel="stylesheet">
</head>
<body class="app-body">

<nav class="navbar navbar-expand-lg app-navbar">
  <div class="container">
    <a class="navbar-brand app-brand" href="/dashboard"><i class="bi bi-tools me-1"></i>Repair App</a>

    <button class="navbar-toggler app-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="topNav">
      <div class="navbar-nav ms-auto gap-lg-2">
        <?php if (isset($_SESSION['user']) && is_array($_SESSION['user'])): ?>
          <a class="nav-link app-navlink" href="/dashboard">Dashboard</a>
          <a class="nav-link app-navlink" href="/appointments">Appointments</a>

          <?php if (($_SESSION['user']['role'] ?? 'client') === 'admin'): ?>
            <a class="nav-link app-navlink" href="/admin/appointments">Admin</a>
            <a class="nav-link app-navlink" href="/admin/payments"><i class="bi bi-credit-card me-1"></i>Payments</a>
          <?php endif; ?>

          <form method="post" action="/logout" class="d-inline">
            <button class="btn app-btn app-btn-outline ms-lg-2 mt-2 mt-lg-0">Logout</button>
          </form>
        <?php else: ?>
          <a class="nav-link app-navlink" href="/users/create">Register</a>
          <a class="nav-link app-navlink" href="/login">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="container my-4">
  <?php if (isset($_SESSION['user']) && is_array($_SESSION['user'])): ?>
    <div class="row g-4">
      <aside class="col-lg-3 d-none d-lg-block">
        <div class="app-panel app-sticky">
          <?php require __DIR__ . '/partials/sidebar.php'; ?>
        </div>
      </aside>

      <section class="col-lg-9">
        <div class="app-panel">
          <?= $content ?>
        </div>
      </section>
    </div>
  <?php else: ?>
    <div class="app-panel">
      <?= $content ?>
    </div>
  <?php endif; ?>
</main>

<div id="toast-container" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/app.js"></script>
<?php if (!empty($_SESSION['flash'])): ?>
<script>showToast('<?= htmlspecialchars($_SESSION['flash']['type'], ENT_QUOTES) ?>','<?= htmlspecialchars($_SESSION['flash']['msg'], ENT_QUOTES) ?>');</script>
<?php unset($_SESSION['flash']); endif; ?>
</body>
</html>
