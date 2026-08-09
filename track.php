<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$page_title = 'Track Request';
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper(trim($_POST['request_code'] ?? ''));
    $stmt = $pdo->prepare('SELECT request_code,title,category,municipality,priority,status,created_at,updated_at,resolution_note FROM requests WHERE request_code=?');
    $stmt->execute([$code]);
    $result = $stmt->fetch();
    if (!$result) flash('error', 'No request was found for that tracking code.');
}
require_once 'includes/header.php';
?>
<div class="container narrow section">
    <div class="form-card">
        <span class="eyebrow">PUBLIC TRACKING</span>
        <h1>Track your request</h1>
        <p class="muted">Enter the tracking code received after submitting a road maintenance request.</p>
        <form method="post" class="track-form">
            <input name="request_code" required placeholder="RM-2026-ABC123" value="<?= e($_POST['request_code'] ?? '') ?>">
            <button class="btn primary" type="submit">Track</button>
        </form>
    </div>
    <?php if ($result): ?>
    <div class="table-card track-result">
        <div class="result-code"><?= e($result['request_code']) ?></div>
        <h2><?= e($result['title']) ?></h2>
        <p><?= e($result['municipality']) ?> · <?= e(ucwords(str_replace('_',' ',$result['category']))) ?></p>
        <div class="result-status"><span class="badge large <?= status_class($result['status']) ?>"><?= e(status_label($result['status'])) ?></span></div>
        <?php if ($result['resolution_note']): ?><p><strong>Resolution:</strong> <?= e($result['resolution_note']) ?></p><?php endif; ?>
        <small>Last updated: <?= e(date('d M Y, h:i A', strtotime($result['updated_at']))) ?></small>
    </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
