<?php
$mode = 'admin_create';
$user = null;
ob_start();
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="mb-0">Create User</h1>
    <a class="btn btn-outline-secondary" href="/admin/users">Back</a>
</div>

<form method="post" action="/admin/users/create" class="card p-4 shadow-sm">
    <?php require __DIR__ . '/../partials/user_form.php'; ?>
    <button class="btn btn-primary mt-3">Create</button>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
