<?php
/**
 * Create Settings Table
 * Run this file once to create the settings table for maintenance mode
 */

require_once 'config/init.php';

$messages = [];
$errors = [];

// Create settings table
$sql = "CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Settings table created successfully";

    // Insert default maintenance mode setting
    $check = mysqli_query($conn, "SELECT * FROM settings WHERE setting_key = 'maintenance_mode'");
    if (mysqli_num_rows($check) == 0) {
        $insert = mysqli_query($conn, "INSERT INTO settings (setting_key, setting_value) VALUES ('maintenance_mode', '0')");
        if ($insert) {
            $messages[] = "✅ Default maintenance mode setting added (OFF)";
        }
    } else {
        $messages[] = "ℹ️ Maintenance mode setting already exists";
    }
} else {
    $errors[] = "❌ Error creating settings table: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Settings Table - VAMS</title>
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

        .info {
            background: #DBEAFE;
            color: #1E40AF;
            border-left: 4px solid #3B82F6;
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
    </style>
</head>

<body>
    <div class="container setup-container">
        <div class="login-header">
            <div class="logo-container"></div>
            <h2>Create Settings Table</h2>
            <p class="subtitle">Setup database for maintenance mode</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #DC2626;">⚠️ Errors</h3>
                <?php foreach ($errors as $error): ?>
                    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($messages)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #10B981;">✅ Success</h3>
                <?php foreach ($messages as $msg): ?>
                    <?php
                    $class = 'success';
                    if (strpos($msg, 'ℹ️') !== false) {
                        $class = 'info';
                    }
                    ?>
                    <div class="message <?php echo $class; ?>"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($errors)): ?>
            <div class="message success" style="margin-top: 30px;">
                <strong>🎉 Setup Complete!</strong><br>
                The settings table has been created. You can now access the admin settings page.
            </div>

            <a href="views/admin/settings.php" class="btn">Go to Settings</a>
        <?php endif; ?>

        <p class="info-text" style="margin-top: 30px;">
            <strong>Note:</strong> This script creates the settings table needed for maintenance mode.
            You only need to run this once.
        </p>
    </div>
</body>

</html>