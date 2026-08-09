<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT r.*, u.name AS citizen_name, u.email AS citizen_email FROM requests r JOIN users u ON u.id=r.user_id WHERE r.id=? AND r.user_id=?');
$stmt->execute([$id, $_SESSION['user_id']]);
$request = $stmt->fetch();
if (!$request) { flash('error', 'Request not found.'); redirect('dashboard.php'); }

$hist = $pdo->prepare('SELECT h.*, u.name AS changer FROM status_history h LEFT JOIN users u ON u.id=h.changed_by WHERE h.request_id=? ORDER BY h.changed_at ASC');
$hist->execute([$id]);
$history = $hist->fetchAll();
$page_title = $request['request_code'];
require_once 'includes/header.php';
?>
<div class="container section">
    <div class="page-head">
        <div><span class="eyebrow">REQUEST DETAILS</span><h1><?= e($request['request_code']) ?></h1><p class="muted"><?= e($request['title']) ?></p></div>
        <span class="badge large <?= status_class($request['status']) ?>"><?= e(status_label($request['status'])) ?></span>
    </div>
    <div class="details-grid">
        <div class="table-card">
            <h2>Reported issue</h2>
            <dl class="details">
                <dt>Category</dt><dd><?= e(ucwords(str_replace('_',' ',$request['category']))) ?></dd>
                <dt>Priority</dt><dd><?= e(ucfirst($request['priority'])) ?></dd>
                <dt>Description</dt><dd><?= nl2br(e($request['description'])) ?></dd>
                <dt>Location</dt><dd><?= e(trim($request['province'].' · '.$request['district'].' · '.$request['municipality'].' · Ward '.$request['ward'])) ?></dd>
                <dt>Landmark</dt><dd><?= e($request['landmark'] ?: 'Not provided') ?></dd>
                <dt>Submitted</dt><dd><?= e(date('d M Y, h:i A', strtotime($request['created_at']))) ?></dd>
                <?php if ($request['resolution_note']): ?><dt>Resolution note</dt><dd><?= nl2br(e($request['resolution_note'])) ?></dd><?php endif; ?>
            </dl>
            <?php if ($request['evidence_image']): ?>
                <img class="evidence" src="<?= e($request['evidence_image']) ?>" alt="Evidence photo">
            <?php endif; ?>
        </div>
        <div class="table-card">
            <h2>Status timeline</h2>
            <div class="timeline">
            <?php foreach ($history as $h): ?>
                <div class="timeline-item">
                    <span class="timeline-dot"></span>
                    <div><strong><?= e(status_label($h['status'])) ?></strong><small><?= e(date('d M Y, h:i A', strtotime($h['changed_at']))) ?></small><p><?= e($h['note'] ?: 'Status updated.') ?></p></div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
