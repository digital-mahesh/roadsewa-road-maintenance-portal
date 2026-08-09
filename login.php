<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$page_title = 'Login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) exit('Invalid request token.');

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php');
    }

    flash('error', 'Invalid email or password.');
}

require_once 'includes/header.php';
?>

<style>
.login-page {
    min-height: 620px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 55px 20px;
    box-sizing: border-box;
}

.login-card {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 460px;
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 14px;
    padding: 40px;
    box-sizing: border-box;
    box-shadow: 0 12px 35px rgba(0, 0, 0, .07);
}

.login-header { margin-bottom: 30px; }

.login-header .eyebrow {
    display: inline-block;
    margin-bottom: 12px;
    color: #087f5b;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.login-header h1 {
    margin: 0 0 10px;
    color: #111827;
    font-size: 32px;
    line-height: 1.2;
}

.login-header p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
}

.login-alert {
    margin-bottom: 20px;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 14px;
}

.login-form {
    position: relative;
    z-index: 20;
    width: 100%;
    margin: 0;
}

.login-form-group { margin-bottom: 20px; }

.login-form-group label {
    display: block;
    margin-bottom: 8px;
    color: #1f2937;
    font-size: 14px;
    font-weight: 600;
}

.login-form-group input {
    display: block;
    width: 100%;
    height: 48px;
    box-sizing: border-box;
    padding: 0 14px;
    border: 1px solid #d1d9e0;
    border-radius: 8px;
    background: #fff;
    color: #111827;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.login-form-group input::placeholder { color: #9ca3af; }
.login-form-group input:hover { border-color: #aeb8c2; }

.login-form-group input:focus {
    border-color: #087f5b;
    box-shadow: 0 0 0 3px rgba(8, 127, 91, .10);
}

.login-button {
    position: relative;
    z-index: 30;
    display: block;
    width: 100%;
    min-height: 48px;
    margin-top: 5px;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    background: #087f5b;
    color: #fff;
    font-family: inherit;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.2;
    text-align: center;
    cursor: pointer;
    pointer-events: auto;
    opacity: 1;
    appearance: none;
    -webkit-appearance: none;
    transition: background .2s ease, transform .1s ease, box-shadow .2s ease;
}

.login-button:hover {
    background: #066b4d;
    box-shadow: 0 4px 12px rgba(8, 127, 91, .20);
}

.login-button:active {
    background: #055b42;
    transform: translateY(1px);
}

.login-button:focus {
    outline: 3px solid rgba(8, 127, 91, .20);
    outline-offset: 2px;
}

.login-footer {
    margin-top: 26px;
    padding-top: 20px;
    border-top: 1px solid #edf0f2;
    text-align: center;
}

.login-footer p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
}

.login-footer a {
    color: #087f5b;
    font-weight: 700;
    text-decoration: none;
}

.login-footer a:hover { text-decoration: underline; }

@media (max-width: 600px) {
    .login-page { min-height: auto; padding: 35px 15px; }
    .login-card { padding: 30px 25px; }
    .login-header h1 { font-size: 28px; }
}
</style>

<div class="login-page">
    <div class="login-card">

        <div class="login-header">
            <span class="eyebrow">SECURE ACCESS</span>
            <h1>Sign in</h1>
            <p>Access your Road Maintenance Request Portal account.</p>
        </div>

        <?php if ($msg = flash('error')): ?>
            <div class="alert error login-alert">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success login-alert">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" class="login-form">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

            <div class="login-form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="login-form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button
                type="submit"
                name="login"
                value="1"
                class="login-button"
            >Sign In</button>
        </form>

        <div class="login-footer">
            <p>
                Don't have an account?
                <a href="register.php">Create an account</a>
            </p>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
