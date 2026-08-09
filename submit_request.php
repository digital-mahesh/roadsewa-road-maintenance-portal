<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_login();
$page_title = 'Submit Road Maintenance Request';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) exit('Invalid request token.');

    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $municipality = trim($_POST['municipality'] ?? '');
    $ward = trim($_POST['ward'] ?? '');
    $landmark = trim($_POST['landmark'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';

    $allowedCategories = ['pothole','damaged_road','blocked_drain','landslide','streetlight','drainage','other'];
    $allowedPriority = ['low','medium','high','urgent'];

    if ($title === '' || $description === '' || $municipality === '' || !in_array($category, $allowedCategories, true) || !in_array($priority, $allowedPriority, true)) {
        flash('error', 'Please complete all required fields.');
    } else {
        $imagePath = null;
        if (!empty($_FILES['evidence']['name'])) {
            $file = $_FILES['evidence'];
            $allowed = ['image/jpeg','image/png','image/webp'];
            if ($file['error'] !== UPLOAD_ERR_OK || !in_array($file['type'], $allowed, true) || $file['size'] > 3*1024*1024) {
                flash('error', 'Evidence must be JPG, PNG or WEBP and smaller than 3 MB.');
                require_once 'includes/header.php';
                goto render_form;
            }
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $safeName = bin2hex(random_bytes(12)) . '.' . $ext;
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $safeName);
            $imagePath = 'uploads/' . $safeName;
        }

        $code = generate_request_code($pdo);
        $stmt = $pdo->prepare('INSERT INTO requests (user_id,request_code,title,category,description,province,district,municipality,ward,landmark,priority,evidence_image,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $_SESSION['user_id'], $code, $title, $category, $description, $province, $district,
            $municipality, $ward, $landmark, $priority, $imagePath, 'submitted'
        ]);
        $requestId = (int)$pdo->lastInsertId();
        $hist = $pdo->prepare('INSERT INTO status_history (request_id,status,note,changed_by) VALUES (?,?,?,?)');
        $hist->execute([$requestId, 'submitted', 'Request submitted by citizen.', $_SESSION['user_id']]);

        flash('success', 'Request submitted successfully. Your tracking code is ' . $code . '.');
        redirect('request_details.php?id=' . $requestId);
    }
}
require_once 'includes/header.php';
render_form:
?>
<div class="container section">
    <div class="page-head">
        <div><span class="eyebrow">NEW REQUEST</span><h1>Report a road problem</h1><p class="muted">Provide enough information for the maintenance team to locate and understand the issue.</p></div>
    </div>
    <div class="form-card wide">
        <form method="post" enctype="multipart/form-data" class="form-grid two">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <label>Problem title *<input name="title" required placeholder="e.g. Large pothole near bus stop" value="<?= e($_POST['title'] ?? '') ?>"></label>
            <label>Problem category *
                <select name="category" required>
                    <option value="">Select category</option>
                    <?php foreach (['pothole'=>'Pothole','damaged_road'=>'Damaged Road','blocked_drain'=>'Blocked Drain','landslide'=>'Landslide','streetlight'=>'Streetlight','drainage'=>'Drainage','other'=>'Other'] as $k=>$v): ?>
                    <option value="<?= $k ?>" <?= (($_POST['category'] ?? '') === $k) ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="span-2">Description *
                <textarea name="description" rows="5" required placeholder="Explain what is damaged, how severe it is, and any safety concern."><?= e($_POST['description'] ?? '') ?></textarea>
            </label>
            <label>Province<input name="province" placeholder="e.g. Koshi Province" value="<?= e($_POST['province'] ?? '') ?>"></label>
            <label>District<input name="district" placeholder="e.g. Sunsari" value="<?= e($_POST['district'] ?? '') ?>"></label>
            <label>Municipality / Rural Municipality *<input name="municipality" required placeholder="e.g. Itahari Sub-Metropolitan City" value="<?= e($_POST['municipality'] ?? '') ?>"></label>
            <label>Ward No.<input name="ward" value="<?= e($_POST['ward'] ?? '') ?>"></label>
            <label class="span-2">Nearest landmark / road name<input name="landmark" placeholder="e.g. Main Road, near XYZ Chowk" value="<?= e($_POST['landmark'] ?? '') ?>"></label>
            <label>Priority
                <select name="priority">
                    <?php foreach (['low'=>'Low','medium'=>'Medium','high'=>'High','urgent'=>'Urgent'] as $k=>$v): ?>
                    <option value="<?= $k ?>" <?= (($_POST['priority'] ?? 'medium') === $k) ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Evidence photo<input type="file" name="evidence" accept="image/jpeg,image/png,image/webp"><small>Optional · JPG/PNG/WEBP · max 3 MB</small></label>
            <div class="form-actions span-2">
                <a class="btn outline" href="dashboard.php">Cancel</a>
                <button class="btn primary" type="submit">Submit Request</button>
            </div>
        </form>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
