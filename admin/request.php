<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT r.*, u.name AS citizen_name, u.email AS citizen_email, u.phone AS citizen_phone FROM requests r JOIN users u ON u.id=r.user_id WHERE r.id=?');
$stmt->execute([$id]);
$request = $stmt->fetch();
if (!$request) { flash('error', 'Request not found.'); redirect('dashboard.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) exit('Invalid request token.');
    $newStatus = $_POST['status'] ?? '';
    $note = trim($_POST['note'] ?? '');
    $resolution = trim($_POST['resolution_note'] ?? '');
    $allowed = ['submitted','under_review','assigned','in_progress','resolved','rejected'];
    if (!in_array($newStatus, $allowed, true)) {
        flash('error', 'Invalid status.');
    } else {
        $pdo->beginTransaction();
        $up = $pdo->prepare('UPDATE requests SET status=?, resolution_note=?, updated_at=NOW() WHERE id=?');
        $up->execute([$newStatus, $resolution ?: null, $id]);
        $hist = $pdo->prepare('INSERT INTO status_history (request_id,status,note,changed_by) VALUES (?,?,?,?)');
        $hist->execute([$id, $newStatus, $note ?: ('Status changed to '.status_label($newStatus).'.'), $_SESSION['user_id']]);
        $pdo->commit();
        flash('success', 'Request status updated.');
        redirect('request.php?id='.$id);
    }
}
$hist = $pdo->prepare('SELECT h.*, u.name AS changer FROM status_history h LEFT JOIN users u ON u.id=h.changed_by WHERE h.request_id=? ORDER BY h.changed_at DESC');
$hist->execute([$id]); $history = $hist->fetchAll();
$page_title = 'Manage '.$request['request_code'];
require_once '../includes/header.php';
?>
<div class="container section">
    <div class="page-head">
        <div><span class="eyebrow">MANAGE REQUEST</span><h1><?= e($request['request_code']) ?></h1><p class="muted"><?= e($request['title']) ?></p></div>
        <a class="btn outline" href="dashboard.php">← Back</a>
    </div>
    <div class="details-grid">
        <div class="table-card">
            <h2>Citizen report</h2>
            <dl class="details">
                <dt>Citizen</dt><dd><?= e($request['citizen_name']) ?> · <?= e($request['citizen_email']) ?></dd>
                <dt>Phone</dt><dd><?= e($request['citizen_phone'] ?: 'Not provided') ?></dd>
                <dt>Category</dt><dd><?= e(ucwords(str_replace('_',' ',$request['category']))) ?></dd>
                <dt>Priority</dt><dd><?= e(ucfirst($request['priority'])) ?></dd>
                <dt>Description</dt><dd><?= nl2br(e($request['description'])) ?></dd>
                <dt>Location</dt><dd><?= e($request['province'].' · '.$request['district'].' · '.$request['municipality'].' · Ward '.$request['ward']) ?></dd>
                <dt>Landmark</dt><dd><?= e($request['landmark'] ?: 'Not provided') ?></dd>
            </dl>
            <?php if ($request['evidence_image']): ?><img class="evidence" src="../<?= e($request['evidence_image']) ?>" alt="Evidence"><?php endif; ?>
        </div>
        <div>
            <div class="form-card">
                <span class="eyebrow">WORKFLOW UPDATE</span>
                <h2>Change status</h2>
                <form method="post" class="form-grid">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                    <label>Status
                        <select name="status">
                        <?php foreach (['submitted','under_review','assigned','in_progress','resolved','rejected'] as $s): ?>
                            <option value="<?= $s ?>" <?= $request['status']===$s?'selected':'' ?>><?= e(status_label($s)) ?></option>
                        <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Internal/public update note<textarea name="note" rows="4" placeholder="e.g. Site inspection completed."><?= e($_POST['note'] ?? '') ?></textarea></label>
                    <label>Resolution note<textarea name="resolution_note" rows="4" placeholder="Optional note shown after resolution."><?= e($request['resolution_note'] ?? '') ?></textarea></label>
                    <button class="btn primary full" type="submit">Save Status Update</button>
                </form>
            </div>
            <div class="table-card">
                <h2>History</h2>
                <div class="timeline">
                <?php foreach ($history as $h): ?>
                    <div class="timeline-item"><span class="timeline-dot"></span><div><strong><?= e(status_label($h['status'])) ?></strong><small><?= e(date('d M Y, h:i A', strtotime($h['changed_at']))) ?> · <?= e($h['changer'] ?? 'System') ?></small><p><?= e($h['note']) ?></p></div></div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
