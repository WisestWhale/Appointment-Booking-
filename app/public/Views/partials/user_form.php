<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">First name</label>
    <input name="name" class="form-control" required value="<?= htmlspecialchars($user['name'] ?? '') ?>">
  </div>

  <div class="col-md-6">
    <label class="form-label">Last name</label>
    <input name="surname" class="form-control" required value="<?= htmlspecialchars($user['surname'] ?? '') ?>">
  </div>

  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input name="email" type="email" class="form-control" required value="<?= htmlspecialchars($user['email'] ?? '') ?>">
  </div>

  <div class="col-md-6">
    <label class="form-label">Date of birth</label>
    <input name="date_of_birth" type="date" class="form-control" required value="<?= htmlspecialchars($user['date_of_birth'] ?? '') ?>">
  </div>


  <?php if (($mode ?? '') === 'public_register' || ($mode ?? '') === 'admin_create'): ?>
    <div class="col-12">
      <label class="form-label">Password</label>
      <input name="password" type="password" class="form-control" required>
    </div>
  <?php endif; ?>

  <?php if (($mode ?? '') === 'admin_create'): ?>
    <div class="col-12">
      <label class="form-label">Role</label>
      <select name="role" class="form-select" required>
        <option value="client">client</option>
        <option value="technician">technician</option>
        <option value="admin">admin</option>
      </select>
    </div>
  <?php endif; ?>

  <?php if (($mode ?? '') === 'admin_edit'): ?>
    <div class="col-12">
      <label class="form-label">Role</label>
      <select name="role" class="form-select" required>
        <option value="client" <?= (($user['role'] ?? '') === 'client') ? 'selected' : '' ?>>client</option>
        <option value="technician" <?= (($user['role'] ?? '') === 'technician') ? 'selected' : '' ?>>technician</option>
        <option value="admin" <?= (($user['role'] ?? '') === 'admin') ? 'selected' : '' ?>>admin</option>
      </select>
    </div>

    <div class="col-12">
      <label class="form-label">New password (optional)</label>
      <input name="new_password" type="password" class="form-control">
    </div>
  <?php endif; ?>
</div>
