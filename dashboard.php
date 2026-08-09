<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_login();
$page_title = 'Citizen Dashboard';

$stmt = $pdo->prepare('SELECT * FROM requests WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();
require_once 'includes/header.php';
?>
<div class="container section">
    <div class="page-head">
        <div><span class="eyebrow">CITIZEN DASHBOARD</span><h1>Hello, <?= e($_SESSION['name']) ?></h1><p class="muted">Manage and track your submitted road maintenance requests.</p></div>
        <a class="btn primary" href="submit_request.php">+ New Request</a>
    </div>
    <div class="table-card">
        <div class="table-title"><h2>Your requests</h2><span><?= count($requests) ?> total</span></div>
        <?php if (!$requests): ?>
            <div class="empty">No requests yet. <a href="submit_request.php">Report a road problem</a>.</div>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Request Code</th><th>Problem</th><th>Location</th><th>Priority</th><th>Status</th><th>Date</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td><strong><?= e($r['request_code']) ?></strong></td>
                    <td><?= e($r['title']) ?></td>
                    <td><?= e($r['municipality']) ?></td>
                    <td><?= e(ucfirst($r['priority'])) ?></td>
                    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
                    <td><?= e(date('Y-m-d', strtotime($r['created_at']))) ?></td>
                    <td><a class="text-link" href="request_details.php?id=<?= (int)$r['id'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
