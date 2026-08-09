<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$page_title = 'Create Account';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) exit('Invalid request token.');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        flash('error', 'Enter a valid name, email and password of at least 6 characters.');
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            flash('error', 'An account with this email already exists.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name,email,phone,password,role) VALUES (?,?,?,?,?)');
            $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), 'citizen']);
            flash('success', 'Account created. You can now log in.');
            redirect('login.php');
        }
    }
}
require_once 'includes/header.php';
?>
<div class="container narrow section">
    <div class="form-card">
        <span class="eyebrow">CITIZEN ACCOUNT</span>
        <h1>Create an account</h1>
        <p class="muted">Register once to submit and track your road maintenance requests.</p>
        <form method="post" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <label>Full name<input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
            <label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
            <label>Phone number<input name="phone" value="<?= e($_POST['phone'] ?? '') ?>"></label>
            <label>Password<input type="password" name="password" minlength="6" required></label>
            <button class="btn primary full" type="submit">Create Account</button>
        </form>
        <p class="form-foot">Already registered? <a href="login.php">Log in</a></p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
