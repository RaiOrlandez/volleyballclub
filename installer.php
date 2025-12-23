<?php
/**
 * Password Installer for VAMS
 * Run this to reset admin and user passwords to default values
 */
require_once 'config/init.php';

$messages = [];
$errors = [];
$success = false;

// Check if database and tables exist
$tables_check = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (!$tables_check || mysqli_num_rows($tables_check) == 0) {
    $errors[] = "Database tables not found. Please run setup_database.php first.";
} else {
    // Check if users exist
    $result = mysqli_query($conn, "SELECT email, role FROM users ORDER BY role DESC");

    if (!$result) {
        $errors[] = "Error checking users: " . mysqli_error($conn);
    } elseif (mysqli_num_rows($result) == 0) {
        $errors[] = "No users found in database. Please run setup_database.php first.";
    } else {
        // Reset passwords
        $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $user_pass = password_hash('user123', PASSWORD_DEFAULT);

        $sql1 = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = 'admin@vams.test'");
        mysqli_stmt_bind_param($sql1, 's', $admin_pass);
        $result1 = mysqli_stmt_execute($sql1);

        $sql2 = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = 'user@vams.test'");
        mysqli_stmt_bind_param($sql2, 's', $user_pass);
        $result2 = mysqli_stmt_execute($sql2);

        if ($result1 && $result2) {
            $success = true;
            $messages[] = "✅ Passwords have been reset successfully!";
            $messages[] = "📧 Admin: admin@vams.test / admin123";
            $messages[] = "📧 User: user@vams.test / user123";
        } else {
            $errors[] = "Error updating passwords: " . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Installer - VAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .setup-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
        }

        .message {
            padding: 12px 16px;
            margin: 10px 0;
            border-radius: 8px;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .success {
            background: #D1FAE5;
            color: #065F46;
            border-left: 4px solid #10B981;
        }

        .error {
            background: #FEE2E2;
            color: #DC2626;
            border-left: 4px solid #DC2626;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: var(--gradient-primary);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .credentials-box {
            background: #F3F4F6;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            border-left: 4px solid var(--primary-orange);
        }

        .credentials-box h3 {
            margin-top: 0;
            color: var(--primary-blue);
            font-size: 1.1rem;
        }

        .credential-item {
            background: white;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="container setup-container">
        <div class="login-header">
            <div class="logo-container"></div>
            <h2>Password Installer</h2>
            <p class="subtitle">Reset default passwords for VAMS</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #DC2626;">⚠️ Error</h3>
                <?php foreach ($errors as $error): ?>
                    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>

                <a href="setup_database.php" class="btn">Run Database Setup</a>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="margin-top: 30px;">
                <div class="message success">
                    <strong>🎉 Success!</strong><br>
                    Passwords have been reset to default values.
                </div>

                <div class="credentials-box">
                    <h3>🔑 Login Credentials</h3>
                    <div class="credential-item">
                        <strong>Admin Account:</strong><br>
                        Email: admin@vams.test<br>
                        Password: admin123
                    </div>
                    <div class="credential-item">
                        <strong>User Account:</strong><br>
                        Email: user@vams.test<br>
                        Password: user123
                    </div>
                </div>

                <a href="views/auth/login.php" class="btn">Go to Login Page</a>
            </div>

            <p class="info-text" style="margin-top: 30px;">
                <strong>⚠️ Security Note:</strong> For production use, please change these default passwords
                and delete this installer.php file.
            </p>
        <?php endif; ?>
    </div>
</body>

</html>