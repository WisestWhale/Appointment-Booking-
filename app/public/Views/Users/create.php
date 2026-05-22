<?php ob_start(); ?>

<?php
$mode = $mode ?? 'public_register';
$user = $user ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$title = ($mode === 'admin_create') ? 'Create user' : 'Register';
$action = ($mode === 'admin_create') ? '/admin/users/create' : '/users/create';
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

<?php if ($mode === 'admin_create'): ?>
    <p><a href="/admin/users">Back</a></p>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
