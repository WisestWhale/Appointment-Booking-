<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="mb-0">Manage Users</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="/admin/users/create">Create User</a>
        <a class="btn btn-outline-secondary" href="/dashboard">Back</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th style="width: 150px;">Role</th>
                        <th style="width: 120px;">DOB</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int)$u['id'] ?></td>
                        <td><?= htmlspecialchars(trim(($u['name'] ?? '') . ' ' . ($u['surname'] ?? ''))) ?></td>
                        <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($u['role'] ?? '') ?></td>
                        <td><?= htmlspecialchars($u['date_of_birth'] ?? '') ?></td>
                        <td class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-dark" href="/admin/users/<?= (int)$u['id'] ?>">Edit</a>
                            <form method="post" action="/admin/users/<?= (int)$u['id'] ?>/role" class="d-flex gap-2">
                                <select class="form-select form-select-sm" name="role" required>
                                    <option value="client" <?= (($u['role'] ?? 'client') === 'client') ? 'selected' : '' ?>>client</option>
                                    <option value="technician" <?= (($u['role'] ?? '') === 'technician') ? 'selected' : '' ?>>technician</option>
                                    <option value="admin" <?= (($u['role'] ?? '') === 'admin') ? 'selected' : '' ?>>admin</option>
                                </select>
                                <button class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($users) === 0): ?>
                    <tr>
                        <td colspan="6" class="text-center p-4">No users found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
