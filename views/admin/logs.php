<?php
require_once '../../config/init.php';
if (!is_admin())
    redirect('../../views/auth/login.php');

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 50;
$offset = ($page - 1) * $per_page;

// Get total count
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM activity_logs");
$total_logs = mysqli_fetch_assoc($count_query)['total'];
$total_pages = ceil($total_logs / $per_page);

// Get logs
$logs_query = mysqli_query($conn, "SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT $per_page OFFSET $offset");

$current_page = 'logs';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - VAMS</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <style>
        .logs-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .logs-table th {
            background: linear-gradient(135deg, #004E89 0%, #003A6B 100%);
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .logs-table td {
            padding: 12px;
            border-bottom: 1px solid #E5E7EB;
            font-size: 0.9rem;
        }

        .logs-table tr:hover {
            background: #F9FAFB;
        }

        .action-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .action-login {
            background: #D1FAE5;
            color: #065F46;
        }

        .action-failed {
            background: #FEE2E2;
            color: #DC2626;
        }

        .action-blocked {
            background: #FEF3C7;
            color: #92400E;
        }

        .action-other {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: var(--spacing-lg);
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: var(--dark-navy);
            background: white;
            border: 1px solid #E5E7EB;
            font-weight: 500;
        }

        .pagination a:hover {
            background: #F3F4F6;
        }

        .pagination .active {
            background: var(--gradient-primary);
            color: white;
            border-color: var(--primary-orange);
        }

        .filter-bar {
            display: flex;
            gap: 12px;
            margin-bottom: var(--spacing-lg);
            flex-wrap: wrap;
        }

        .filter-bar select,
        .filter-bar input {
            padding: 8px 12px;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">Activity Logs</h1>
                <p class="dashboard-subtitle">Monitor user activities and system events</p>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2 class="section-title">📋 Recent Activity</h2>
                    <span class="badge badge-info"><?php echo number_format($total_logs); ?> Total Logs</span>
                </div>

                <?php if (mysqli_num_rows($logs_query) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="logs-table">
                            <thead>
                                <tr>
                                    <th>Date/Time</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Description</th>
                                    <th>IP Address</th>
                                    <th>User Agent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($log = mysqli_fetch_assoc($logs_query)): ?>
                                    <?php
                                    $action_class = 'action-other';
                                    if (strpos($log['action'], 'Login') !== false && strpos($log['action'], 'Failed') === false) {
                                        $action_class = 'action-login';
                                    } elseif (strpos($log['action'], 'Failed') !== false) {
                                        $action_class = 'action-failed';
                                    } elseif (strpos($log['action'], 'Blocked') !== false) {
                                        $action_class = 'action-blocked';
                                    }
                                    ?>
                                    <tr>
                                        <td style="white-space: nowrap;">
                                            <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($log['user_name'] ?: 'Unknown'); ?></strong>
                                            <?php if ($log['user_id']): ?>
                                                <br><small style="color: #9CA3AF;">ID: <?php echo $log['user_id']; ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="action-badge <?php echo $action_class; ?>">
                                                <?php echo htmlspecialchars($log['action']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($log['description']); ?></td>
                                        <td style="font-family: monospace; font-size: 0.85rem;">
                                            <?php echo htmlspecialchars($log['ip_address']); ?>
                                        </td>
                                        <td
                                            style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.8rem; color: #6B7280;">
                                            <?php echo htmlspecialchars($log['user_agent']); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>">← Previous</a>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="active"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>">Next →</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <p class="empty-text">No activity logs yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>