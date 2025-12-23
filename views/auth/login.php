<?php
require_once '../../config/init.php';
if (is_logged_in())
    redirect('../../index.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    $q = mysqli_prepare($conn, "SELECT id,name,email,password,role FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($q, 's', $email);
    mysqli_stmt_execute($q);
    $res = mysqli_stmt_get_result($q);
    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($pass, $user['password'])) {
            // Check if maintenance mode and user is not admin
            if (is_maintenance_mode() && $user['role'] !== 'admin') {
                $err = 'System is under maintenance. Only administrators can access at this time.';
                log_activity('Login Blocked', 'User tried to login during maintenance mode', $user['id'], $user['name']);
            } else {
                $_SESSION['user'] = $user;
                log_activity('Login', 'User logged in successfully', $user['id'], $user['name']);
                redirect('../../index.php');
            }
        } else {
            $err = 'Invalid credentials.';
            log_activity('Failed Login', 'Invalid password for email: ' . $email, null, $email);
        }
    } else {
        $err = 'User not found.';
        log_activity('Failed Login', 'Login attempt with non-existent email: ' . $email, null, $email);
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Volleyball Association Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="login-header">
            <div class="logo-container"></div>
            <h2>Volleyball Association<br>Management System</h2>
            <p class="subtitle">Sign in to access your account</p>
        </div>

        <?php if ($err): ?>
            <p class="error"><?php echo htmlspecialchars($err); ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" placeholder="Enter your email" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit">Sign In</button>
        </form>

        <div
            style="text-align: center; margin-top: var(--spacing-lg); padding-top: var(--spacing-lg); border-top: 1px solid #E5E7EB;">
            Don't have an account? <a href="register.php"
                style="color: var(--primary-blue); text-decoration: none; font-weight: 600; transition: color 0.3s ease;">Register
                here</a>
        </div>

        <p class="info-text">
            <strong>Demo Credentials:</strong><br>
            Run <code>installer.php</code> to set up:<br>
            Admin: admin@vams.test / admin123 | User: user@vams.test / user123
        </p>
    </div>
</body>

</html>