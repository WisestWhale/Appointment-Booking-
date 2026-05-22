<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="mb-1">Profile</h1>
    <div class="small" style="color:var(--muted)">Manage your account details and password.</div>
  </div>
  <div class="d-flex align-items-center justify-content-center rounded-circle"
       style="width:52px;height:52px;background:rgba(201,168,106,.14);border:1px solid rgba(201,168,106,.3);font-size:1.3rem;font-weight:700;color:var(--gold2)">
    <?= strtoupper(substr(htmlspecialchars($user['name'] ?? 'U'), 0, 1)) ?>
  </div>
</div>

<div class="row g-4">

  <!-- Edit profile -->
  <div class="col-12 col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="fw-semibold mb-3"><i class="bi bi-person me-2" style="color:#60a5fa"></i>Personal Info</div>
        <form method="POST" action="/profile">
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label">First name</label>
              <input class="form-control" type="text" name="name"
                     value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </div>
            <div class="col-6">
              <label class="form-label">Last name</label>
              <input class="form-control" type="text" name="surname"
                     value="<?= htmlspecialchars($user['surname'] ?? '') ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email"
                     value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Date of birth</label>
              <input class="form-control" type="date" name="date_of_birth"
                     value="<?= htmlspecialchars($user['date_of_birth'] ?? '') ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Role</label>
              <input class="form-control" type="text"
                     value="<?= htmlspecialchars(ucfirst($user['role'] ?? 'client')) ?>" disabled>
            </div>
            <div class="col-12">
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-check-lg me-1"></i>Save changes
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Change password -->
  <div class="col-12 col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="fw-semibold mb-3"><i class="bi bi-lock me-2" style="color:var(--gold)"></i>Change Password</div>
        <form method="POST" action="/profile/password">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Current password</label>
              <input class="form-control" type="password" name="current_password"
                     placeholder="Enter current password" required>
            </div>
            <div class="col-12">
              <label class="form-label">New password</label>
              <input class="form-control" type="password" name="new_password" id="newPw"
                     placeholder="At least 4 characters" required>
            </div>
            <div class="col-12">
              <label class="form-label">Confirm new password</label>
              <input class="form-control" type="password" name="confirm_password" id="confirmPw"
                     placeholder="Repeat new password" required>
              <div id="pwMismatch" class="form-text" style="color:#f87171;display:none">
                <i class="bi bi-x-circle me-1"></i>Passwords do not match.
              </div>
            </div>
            <div class="col-12">
              <button class="btn btn-primary" type="submit" id="changePwBtn">
                <i class="bi bi-shield-lock me-1"></i>Change password
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

<script>
// Live password match check
const newPw     = document.getElementById('newPw');
const confirmPw = document.getElementById('confirmPw');
const mismatch  = document.getElementById('pwMismatch');
const pwBtn     = document.getElementById('changePwBtn');

function checkPw() {
  const bad = confirmPw.value.length > 0 && newPw.value !== confirmPw.value;
  mismatch.style.display = bad ? '' : 'none';
  pwBtn.disabled = bad;
}
newPw?.addEventListener('input', checkPw);
confirmPw?.addEventListener('input', checkPw);
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
