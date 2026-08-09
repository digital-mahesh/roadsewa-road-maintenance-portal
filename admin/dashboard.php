<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_admin();
$page_title = 'Admin Dashboard';

$counts = [];
foreach (['submitted','under_review','assigned','in_progress','resolved','rejected'] as $s) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM requests WHERE status=?');
    $stmt->execute([$s]);
    $counts[$s] = (int)$stmt->fetchColumn();
}
$total = array_sum($counts);

$filter = $_GET['status'] ?? '';
$sql = 'SELECT r.*, u.name AS citizen_name FROM requests r JOIN users u ON u.id=r.user_id';
$params = [];
if (in_array($filter, array_keys($counts), true)) { $sql .= ' WHERE r.status=?'; $params[] = $filter; }
$sql .= ' ORDER BY r.created_at DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $requests = $stmt->fetchAll();
require_once '../includes/header.php';
?>
<div class="container section">
    <div class="page-head">
        <div><span class="eyebrow">ADMINISTRATION</span><h1>Maintenance control center</h1><p class="muted">Review citizen requests and update their workflow status.</p></div>
        <a class="btn outline" href="../logout.php">Sign out</a>
    </div>
    <div class="admin-stats">
        <a href="dashboard.php"><strong><?= $total ?></strong><span>Total</span></a>
        <a href="?status=submitted"><strong><?= $counts['submitted'] ?></strong><span>Submitted</span></a>
        <a href="?status=under_review"><strong><?= $counts['under_review'] ?></strong><span>Under Review</span></a>
        <a href="?status=assigned"><strong><?= $counts['assigned'] ?></strong><span>Assigned</span></a>
        <a href="?status=in_progress"><strong><?= $counts['in_progress'] ?></strong><span>In Progress</span></a>
        <a href="?status=resolved"><strong><?= $counts['resolved'] ?></strong><span>Resolved</span></a>
    </div>
    <div class="table-card">
        <div class="table-title"><h2>Requests <?= $filter ? '· '.e(status_label($filter)) : '' ?></h2><span><?= count($requests) ?> shown</span></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Code</th><th>Citizen</th><th>Problem</th><th>Location</th><th>Priority</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($requests as $r): ?>
            <tr>
                <td><strong><?= e($r['request_code']) ?></strong></td>
                <td><?= e($r['citizen_name']) ?></td>
                <td><?= e($r['title']) ?></td>
                <td><?= e($r['municipality']) ?></td>
                <td><?= e(ucfirst($r['priority'])) ?></td>
                <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
                <td><a class="text-link" href="request.php?id=<?= (int)$r['id'] ?>">Manage</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
