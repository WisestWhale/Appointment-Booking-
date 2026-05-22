<?php
$existing = (string)($appointment['appointment_time'] ?? '');
ob_start();
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h1 class="mb-1">Reschedule Appointment</h1>
        <div class="text-muted">Appointment #<?= (int)($appointment['id'] ?? 0) ?> — <?= htmlspecialchars($appointment['service_name'] ?? '') ?></div>
    </div>
    <a class="btn btn-outline-secondary" href="/appointments">Back</a>
</div>

<form method="post" action="/appointments/<?= (int)$appointment['id'] ?>/reschedule" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label class="form-label">New date & time</label>
        <input name="appointment_time" class="form-control" required value="<?= htmlspecialchars($existing) ?>">
        <div class="form-text">Use the same format already used in your system.</div>
    </div>

    <button class="btn btn-primary">Save</button>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
