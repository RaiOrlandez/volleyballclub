<?php
/**
 * Database Setup Script for VAMS
 * Run this file once to set up the database, tables, and default users
 */

// Database configuration
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'volleyball_db';

// Connect to MySQL server (without database)
$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS);

if (!$conn) {
    die('❌ MySQL connection error: ' . mysqli_connect_error());
}

$messages = [];
$errors = [];

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS `{$DB_NAME}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Database '{$DB_NAME}' ready";
} else {
    $errors[] = "❌ Error creating database: " . mysqli_error($conn);
}

// Select the database
mysqli_select_db($conn, $DB_NAME);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Table 'users' ready";
} else {
    $errors[] = "❌ Error creating users table: " . mysqli_error($conn);
}

// Create teams table
$sql = "CREATE TABLE IF NOT EXISTS teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    coach VARCHAR(100),
    logo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Table 'teams' ready";
} else {
    $errors[] = "❌ Error creating teams table: " . mysqli_error($conn);
}

// Create players table
$sql = "CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100),
    dob DATE,
    position VARCHAR(50),
    height_cm INT,
    number INT,
    status ENUM('active','injured','retired') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL
)";
if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Table 'players' ready";
} else {
    $errors[] = "❌ Error creating players table: " . mysqli_error($conn);
}

// Create matches table
$sql = "CREATE TABLE IF NOT EXISTS matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_a INT,
    team_b INT,
    match_date DATETIME,
    venue VARCHAR(150),
    score_a INT DEFAULT 0,
    score_b INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql)) {
    $messages[] = "✅ Table 'matches' ready";
} else {
    $errors[] = "❌ Error creating matches table: " . mysqli_error($conn);
}

// Check if users already exist
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$row = mysqli_fetch_assoc($result);
$user_count = $row['count'];

if ($user_count == 0) {
    // Insert default users with placeholder passwords
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $user_pass = password_hash('user123', PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role) VALUES
            ('Admin User', 'admin@vams.test', '{$admin_pass}', 'admin'),
            ('Normal User', 'user@vams.test', '{$user_pass}', 'user')";

    if (mysqli_query($conn, $sql)) {
        $messages[] = "✅ Default users created successfully";
        $messages[] = "📧 Admin: admin@vams.test / admin123";
        $messages[] = "📧 User: user@vams.test / user123";
    } else {
        $errors[] = "❌ Error creating users: " . mysqli_error($conn);
    }
} else {
    $messages[] = "ℹ️ Users already exist ({$user_count} users found)";
    $messages[] = "💡 Run installer.php to reset passwords if needed";
}

mysqli_close($conn);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - VAMS</title>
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

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px 24px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-secondary {
            background: var(--gradient-secondary);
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
            <h2>Database Setup</h2>
            <p class="subtitle">Volleyball Association Management System</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #DC2626;">⚠️ Errors Occurred</h3>
                <?php foreach ($errors as $error): ?>
                    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($messages)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #10B981;">Setup Results</h3>
                <?php foreach ($messages as $msg): ?>
                    <?php
                    $class = 'success';
                    if (strpos($msg, 'ℹ️') !== false || strpos($msg, '💡') !== false) {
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
                Your database is ready to use. You can now log in to the system.
            </div>

            <div class="btn-group">
                <a href="views/auth/login.php" class="btn btn-primary">Go to Login</a>
                <a href="installer.php" class="btn btn-secondary">Reset Passwords</a>
            </div>
        <?php else: ?>
            <div class="message error" style="margin-top: 30px;">
                <strong>Setup Failed</strong><br>
                Please check the errors above and ensure:
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>XAMPP MySQL is running</li>
                    <li>Database credentials are correct in config/db.php</li>
                    <li>MySQL user has proper permissions</li>
                </ul>
            </div>
        <?php endif; ?>

        <p class="info-text" style="margin-top: 30px;">
            <strong>Note:</strong> This setup script can be run multiple times safely.
            It will only create what doesn't already exist.
        </p>
    </div>
</body>

</html>