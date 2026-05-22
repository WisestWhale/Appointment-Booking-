<?php ob_start(); ?>

<?php
$mode = $mode ?? 'admin_edit';
$user = $user ?? [];
$errors = $errors ?? [];
$old = $old ?? [];

$id = (int)($user['id'] ?? 0);
$title = 'Edit user';
$action = $id > 0 ? '/admin/users/' . $id : '';
?>

<h1><?= htmlspecialchars($title) ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($action) ?>">
    <?php require __DIR__ . '/../partials/user_form.php'; ?>
    <button type="submit" class="btn btn-primary">Save</button>
</form>

<p><a href="/admin/users">Back</a></p>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
