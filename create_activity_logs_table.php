<?php
/**
 * Create Activity Logs Table
 * Run this file once to create the activity_logs table
 */

require_once 'config/init.php';

$messages = [];
$errors = [];

// Create activity_logs table
$sql = "CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    user_name VARCHAR(255),
    action VARCHAR(255) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";

if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Activity logs table created successfully";

    // Add indexes
    mysqli_query($conn, "CREATE INDEX IF NOT EXISTS idx_user_id ON activity_logs(user_id)");
    mysqli_query($conn, "CREATE INDEX IF NOT EXISTS idx_created_at ON activity_logs(created_at)");
    mysqli_query($conn, "CREATE INDEX IF NOT EXISTS idx_action ON activity_logs(action)");
    $messages[] = "✅ Indexes created for better performance";
} else {
    $errors[] = "❌ Error creating activity_logs table: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Activity Logs Table - VAMS</title>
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
    </style>
</head>

<body>
    <div class="container setup-container">
        <div class="login-header">
            <div class="logo-container"></div>
            <h2>Create Activity Logs Table</h2>
            <p class="subtitle">Setup database for activity logging</p>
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
                    <div class="message success"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($errors)): ?>
            <div class="message success" style="margin-top: 30px;">
                <strong>🎉 Setup Complete!</strong><br>
                The activity_logs table has been created. The system will now track user activities.
            </div>

            <a href="views/admin/logs.php" class="btn">View Activity Logs</a>
        <?php endif; ?>

        <p class="info-text" style="margin-top: 30px;">
            <strong>Note:</strong> This script creates the activity_logs table needed for tracking user activities.
            You only need to run this once.
        </p>
    </div>
</body>

</html>