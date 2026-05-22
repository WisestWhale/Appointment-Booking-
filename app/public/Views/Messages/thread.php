<?php
$status = $appointment['status'] ?? 'pending';
ob_start();
?>

<div class="d-flex align-items-center gap-3 mb-4">
  <a href="/appointments" class="btn btn-sm app-btn app-btn-outline">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h2 class="mb-0" style="font-size:1.2rem">Messages</h2>
    <div class="small text-secondary mt-1">
      <?= htmlspecialchars($appointment['service_name'] ?? '') ?> &bull;
      <?= htmlspecialchars($appointment['device_type'] ?? '') ?>
      <?php if (!empty($appointment['device_model'])): ?>
        <?= htmlspecialchars($appointment['device_model']) ?>
      <?php endif; ?>
      &bull; <span class="status-badge status-<?= htmlspecialchars($status) ?>" style="font-size:10px"><?= htmlspecialchars($status) ?></span>
    </div>
  </div>
</div>

<!-- Message thread -->
<div class="d-flex flex-column gap-3 mb-4"
     style="min-height:240px;max-height:480px;overflow-y:auto;padding-right:4px"
     id="msg-thread">

  <?php if (empty($messages)): ?>
    <div class="text-center py-5">
      <i class="bi bi-chat-dots d-block mb-2" style="font-size:2rem;color:rgba(255,255,255,.2)"></i>
      <div class="text-secondary small">No messages yet. Start the conversation.</div>
    </div>
  <?php else: ?>
    <?php foreach ($messages as $msg): ?>
      <?php
        $isMe   = (int)$msg['sender_id'] === $currentUserId;
        $role   = $msg['sender_role'] ?? 'client';
        $isStaff = in_array($role, ['admin', 'technician'], true);
      ?>
      <div class="d-flex <?= $isMe ? 'justify-content-end' : 'justify-content-start' ?>">
        <div style="max-width:75%">
          <div class="d-flex align-items-baseline gap-2 mb-1 <?= $isMe ? 'flex-row-reverse' : '' ?>">
            <span class="small fw-semibold" style="font-size:12px">
              <?= htmlspecialchars($msg['sender_name'] ?? 'User') ?>
            </span>
            <?php if ($isStaff): ?>
              <span class="badge" style="font-size:9px;background:rgba(212,168,67,.2);color:#d4a843;border:1px solid rgba(212,168,67,.3)">
                <?= htmlspecialchars($role) ?>
              </span>
            <?php endif; ?>
            <span class="text-secondary" style="font-size:11px">
              <?= htmlspecialchars(date('d M H:i', strtotime($msg['created_at'] ?? ''))) ?>
            </span>
          </div>
          <div class="rounded-3 px-3 py-2" style="
            <?php if ($isMe): ?>
              background: rgba(59,130,246,.18);
              border: 1px solid rgba(59,130,246,.3);
              color: #bfdbfe;
            <?php elseif ($isStaff): ?>
              background: rgba(212,168,67,.12);
              border: 1px solid rgba(212,168,67,.25);
              color: #fde68a;
            <?php else: ?>
              background: rgba(255,255,255,.06);
              border: 1px solid rgba(255,255,255,.1);
              color: #e2e8f0;
            <?php endif; ?>
            font-size: 14px; line-height: 1.55; white-space: pre-wrap; word-break: break-word;">
            <?= htmlspecialchars($msg['body'] ?? '') ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <div id="bottom"></div>
</div>

<!-- Post form -->
<form method="POST" action="/appointments/<?= (int)$appointment['id'] ?>/thread" class="d-flex gap-2 align-items-end">
  <textarea
    name="body"
    class="form-control"
    rows="2"
    maxlength="1000"
    placeholder="Type a message…"
    style="resize:none;font-size:14px"
    required
  ></textarea>
  <button type="submit" class="btn app-btn" style="white-space:nowrap;height:fit-content">
    <i class="bi bi-send me-1"></i>Send
  </button>
</form>

<script>
document.getElementById('bottom')?.scrollIntoView({ behavior: 'instant' });
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
