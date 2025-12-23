<?php
/**
 * Database Connection Checker
 * This will help diagnose database connection and user setup issues
 */

// Database configuration
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'volleyball_db';

$results = [];
$errors = [];

// Test 1: Connect to MySQL server
$conn = @mysqli_connect($DB_HOST, $DB_USER, $DB_PASS);
if (!$conn) {
    $errors[] = "❌ Cannot connect to MySQL server";
    $errors[] = "Error: " . mysqli_connect_error();
    $errors[] = "Solution: Make sure MySQL is running in XAMPP Control Panel";
} else {
    $results[] = "✅ Successfully connected to MySQL server";

    // Test 2: Check if database exists
    $db_check = @mysqli_select_db($conn, $DB_NAME);
    if (!$db_check) {
        $errors[] = "❌ Database '{$DB_NAME}' does not exist";
        $errors[] = "Solution: Run setup_database.php to create the database";
    } else {
        $results[] = "✅ Database '{$DB_NAME}' exists";

        // Test 3: Check if users table exists
        $table_check = @mysqli_query($conn, "SHOW TABLES LIKE 'users'");
        if (!$table_check || mysqli_num_rows($table_check) == 0) {
            $errors[] = "❌ Table 'users' does not exist";
            $errors[] = "Solution: Run setup_database.php to create tables";
        } else {
            $results[] = "✅ Table 'users' exists";

            // Test 4: Check if users exist
            $user_check = @mysqli_query($conn, "SELECT id, name, email, role FROM users");
            if (!$user_check) {
                $errors[] = "❌ Cannot query users table";
                $errors[] = "Error: " . mysqli_error($conn);
            } else {
                $user_count = mysqli_num_rows($user_check);
                if ($user_count == 0) {
                    $errors[] = "❌ No users found in database";
                    $errors[] = "Solution: Run setup_database.php to create default users";
                } else {
                    $results[] = "✅ Found {$user_count} user(s) in database";

                    // List all users
                    $results[] = "<br><strong>Users in database:</strong>";
                    while ($user = mysqli_fetch_assoc($user_check)) {
                        $results[] = "• ID: {$user['id']} | Name: {$user['name']} | Email: {$user['email']} | Role: {$user['role']}";
                    }

                    // Test 5: Check specific admin user
                    $admin_check = @mysqli_query($conn, "SELECT id, name, email, role, LENGTH(password) as pass_len FROM users WHERE email = 'admin@vams.test'");
                    if ($admin_check && mysqli_num_rows($admin_check) > 0) {
                        $admin = mysqli_fetch_assoc($admin_check);
                        $results[] = "<br>✅ Admin user found: {$admin['email']}";
                        $results[] = "• Password hash length: {$admin['pass_len']} characters";

                        if ($admin['pass_len'] < 50) {
                            $errors[] = "⚠️ Admin password appears to be incorrectly hashed";
                            $errors[] = "Solution: Run installer.php to reset passwords";
                        } else {
                            $results[] = "✅ Admin password is properly hashed";
                        }
                    } else {
                        $errors[] = "❌ Admin user (admin@vams.test) not found";
                        $errors[] = "Solution: Run setup_database.php to create admin user";
                    }
                }
            }
        }
    }
    mysqli_close($conn);
}

// Determine overall status
$all_good = (count($errors) == 0);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Checker - VAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .checker-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 40px;
        }

        .status-box {
            padding: 20px;
            margin: 20px 0;
            border-radius: 12px;
            border-left: 5px solid;
        }

        .status-success {
            background: #D1FAE5;
            border-color: #10B981;
            color: #065F46;
        }

        .status-error {
            background: #FEE2E2;
            border-color: #DC2626;
            color: #991B1B;
        }

        .result-item {
            padding: 8px 0;
            line-height: 1.8;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            min-width: 150px;
            padding: 12px 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-primary {
            background: var(--gradient-primary);
        }

        .btn-secondary {
            background: var(--gradient-secondary);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
    </style>
</head>

<body>
    <div class="container checker-container">
        <div class="login-header">
            <div class="logo-container"></div>
            <h2>Database Connection Checker</h2>
            <p class="subtitle">Diagnostic tool for VAMS</p>
        </div>

        <?php if ($all_good): ?>
            <div class="status-box status-success">
                <h3 style="margin-top: 0;">🎉 All Checks Passed!</h3>
                <p>Your database is properly configured and ready to use.</p>
            </div>
        <?php else: ?>
            <div class="status-box status-error">
                <h3 style="margin-top: 0;">⚠️ Issues Found</h3>
                <p>Please follow the solutions below to fix the issues.</p>
            </div>
        <?php endif; ?>

        <?php if (!empty($results)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #10B981;">✅ Successful Checks</h3>
                <?php foreach ($results as $result): ?>
                    <div class="result-item"><?php echo $result; ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="margin-top: 30px;">
                <h3 style="color: #DC2626;">❌ Issues Found</h3>
                <?php foreach ($errors as $error): ?>
                    <div class="result-item"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="action-buttons">
            <?php if (!$all_good): ?>
                <a href="setup_database.php" class="btn btn-primary">Run Database Setup</a>
                <a href="installer.php" class="btn btn-secondary">Reset Passwords</a>
            <?php else: ?>
                <a href="views/auth/login.php" class="btn btn-primary">Go to Login</a>
                <a href="installer.php" class="btn btn-secondary">Reset Passwords</a>
            <?php endif; ?>
        </div>

        <div class="info-text" style="margin-top: 30px;">
            <strong>Expected Login Credentials:</strong><br>
            Admin: admin@vams.test / admin123<br>
            User: user@vams.test / user123
        </div>

        <div class="info-text" style="margin-top: 15px;">
            <strong>Refresh this page</strong> after running setup_database.php to see updated results.
        </div>
    </div>
</body>

</html>