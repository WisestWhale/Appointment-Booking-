<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<p>
    Logged in as:
    <strong><?php echo htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
</p>

<p>
    Role:
    <strong><?php echo htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
</p>

<ul>
    <li><a href="/appointments">My Appointments</a></li>

    <?php
    $role = $user['role'] ?? 'client';
    if ($role === 'admin' || $role === 'technician'):
    ?>
        <li><a href="/admin/appointments">Staff/Admin: Manage Appointments</a></li>
    <?php endif; ?>
</ul>

<form method="post" action="/logout">
    <button type="submit">Logout</button>
</form>

</body>
</html>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
