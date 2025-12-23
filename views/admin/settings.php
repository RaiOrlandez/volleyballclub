<?php
require_once '../../config/init.php';
if (!is_admin()) redirect('../../views/auth/login.php');

// Handle maintenance mode toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_maintenance'])) {
    $current_mode = is_maintenance_mode();
    $new_mode = $current_mode ? '0' : '1';
    set_setting('maintenance_mode', $new_mode);
    header('Location: settings.php?updated=1');
    exit;
}

$maintenance_enabled = is_maintenance_mode();
$updated = isset($_GET['updated']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - VAMS</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <style>
        .settings-card {
            background: linear-gradient(135deg, #FFFFFF 0%, #F9FAFB 100%);
            border-radius: var(--radius-lg);
            padding: var(--spacing-xl);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: var(--spacing-lg);
        }
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--spacing-lg);
            border-bottom: 1px solid #E5E7EB;
        }
        .setting-item:last-child {
            border-bottom: none;
        }
        .setting-info h3 {
            margin: 0 0 var(--spacing-xs) 0;
            color: var(--dark-navy);
            font-size: 1.1rem;
        }
        .setting-info p {
            margin: 0;
            color: #6B7280;
            font-size: 0.9rem;
        }
        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 30px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background: var(--gradient-primary);
        }
        input:checked + .slider:before {
            transform: translateX(30px);
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: var(--spacing-md);
        }
        .status-active {
            background: #FEE2E2;
            color: #DC2626;
        }
        .status-inactive {
            background: #D1FAE5;
            color: #065F46;
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php 
        $current_page = 'settings';
        include '../includes/sidebar.php'; 
        ?>
        
        <main class="main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">System Settings</h1>
                <p class="dashboard-subtitle">Manage system configuration and preferences</p>
            </div>

            <?php if ($updated): ?>
                <div class="success-message" style="background: #D1FAE5; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
                    ✅ Settings updated successfully!
                </div>
            <?php endif; ?>

            <div class="settings-card">
                <h2 style="margin: 0 0 var(--spacing-lg) 0; color: var(--dark-navy);">Maintenance Mode</h2>
                
                <div class="setting-item">
                    <div class="setting-info">
                        <h3>
                            🔧 Maintenance Mode
                            <span class="status-badge <?php echo $maintenance_enabled ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo $maintenance_enabled ? 'ACTIVE' : 'INACTIVE'; ?>
                            </span>
                        </h3>
                        <p>
                            <?php if ($maintenance_enabled): ?>
                                System is in maintenance mode. Only administrators can access the system.
                            <?php else: ?>
                                System is accessible to all users. Regular users can login and use the system.
                            <?php endif; ?>
                        </p>
                    </div>
                    <form method="post" style="margin: 0;">
                        <label class="toggle-switch">
                            <input type="checkbox" name="toggle_maintenance" 
                                   <?php echo $maintenance_enabled ? 'checked' : ''; ?>
                                   onchange="this.form.submit()">
                            <span class="slider"></span>
                        </label>
                    </form>
                </div>
            </div>

            <div class="dashboard-section">
                <h3 style="margin: 0 0 var(--spacing-md) 0;">ℹ️ About Maintenance Mode</h3>
                <ul style="color: #6B7280; line-height: 1.8;">
                    <li><strong>When Enabled:</strong> Regular users and new registrations will see a maintenance page</li>
                    <li><strong>Admin Access:</strong> Administrators can still login and access all features</li>
                    <li><strong>Use Cases:</strong> System updates, database maintenance, or troubleshooting</li>
                    <li><strong>User Experience:</strong> Users see a professional maintenance message</li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
