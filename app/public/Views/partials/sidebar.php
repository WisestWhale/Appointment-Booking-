<?php
$role = $_SESSION['user']['role'] ?? 'client';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$appointmentsHref = ($role === 'admin' || $role === 'technician') ? '/admin/appointments' : '/appointments';

$isActive = function (string $href) use ($path): string {
    if ($href === '/') return $path === '/' ? ' active' : '';
    if ($href === '/admin/appointments') return str_starts_with($path, '/admin/appointments') ? ' active' : '';
    if ($href === '/appointments') return str_starts_with($path, '/appointments') ? ' active' : '';
    if ($href === '/admin/users') return str_starts_with($path, '/admin/users') ? ' active' : '';
    if ($href === '/profile')          return str_starts_with($path, '/profile')           ? ' active' : '';
    if ($href === '/admin/analytics') return str_starts_with($path, '/admin/analytics')   ? ' active' : '';
    if ($href === '/admin/services')  return str_starts_with($path, '/admin/services')    ? ' active' : '';
    return $path === $href ? ' active' : '';
};
?>

<div class="list-group">
    <a class="list-group-item list-group-item-action<?= $isActive('/dashboard') ?>" href="/dashboard">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>

    <a class="list-group-item list-group-item-action<?= $isActive($appointmentsHref) ?>" href="<?= $appointmentsHref ?>">
        <i class="bi bi-calendar2-week me-2"></i>Appointments
    </a>

    <?php if ($role === 'admin'): ?>
        <a class="list-group-item list-group-item-action<?= $isActive('/admin/users') ?>" href="/admin/users">
            <i class="bi bi-people me-2"></i>Manage Users
        </a>
        <a class="list-group-item list-group-item-action<?= $isActive('/admin/services') ?>" href="/admin/services">
            <i class="bi bi-wrench-adjustable me-2"></i>Services
        </a>
        <a class="list-group-item list-group-item-action<?= $isActive('/admin/analytics') ?>" href="/admin/analytics">
            <i class="bi bi-bar-chart-line me-2"></i>Analytics
        </a>
    <?php endif; ?>

    <a class="list-group-item list-group-item-action<?= $isActive('/profile') ?>" href="/profile">
        <i class="bi bi-person-circle me-2"></i>Profile
    </a>

    <form method="post" action="/logout" class="p-2">
        <button class="btn app-btn app-btn-outline w-100" type="submit">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
        </button>
    </form>
</div>
