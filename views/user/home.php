<?php
require_once '../../config/init.php';
if (!is_logged_in())
    redirect('../auth/login.php');

// Get statistics
$teams_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM teams");
$players_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM players");

$total_teams = mysqli_fetch_assoc($teams_result)['count'];
$total_players = mysqli_fetch_assoc($players_result)['count'];

// Get recent teams
$teams = mysqli_query($conn, "SELECT id, name, coach, created_at FROM teams ORDER BY created_at DESC LIMIT 6");

// Get recent players
$players = mysqli_query($conn, "SELECT p.id, p.first_name, p.last_name, p.position, t.name as team_name 
                                FROM players p 
                                LEFT JOIN teams t ON p.team_id = t.id 
                                ORDER BY p.created_at DESC LIMIT 6");

$current_page = 'home';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Home - VAMS</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</h1>
                <p class="dashboard-subtitle">View teams, players, and volleyball association information.</p>
            </div>

            <!-- Dashboard Statistics Cards -->
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-value"><?php echo $total_teams; ?></h3>
                            <p class="card-label">Total Teams</p>
                        </div>
                        <div class="card-icon">🏐</div>
                    </div>
                    <div class="card-footer">
                        <a href="teams_list.php" class="card-link">View Teams →</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-value"><?php echo $total_players; ?></h3>
                            <p class="card-label">Total Players</p>
                        </div>
                        <div class="card-icon blue">👥</div>
                    </div>
                    <div class="card-footer">
                        <a href="players_list.php" class="card-link">View Players →</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-value">
                                <?php
                                $avg_players = $total_teams > 0 ? round($total_players / $total_teams, 1) : 0;
                                echo $avg_players;
                                ?>
                            </h3>
                            <p class="card-label">Avg Players/Team</p>
                        </div>
                        <div class="card-icon yellow">📊</div>
                    </div>
                    <div class="card-footer">
                        <span class="badge badge-info">Statistics</span>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-value">👁️</h3>
                            <p class="card-label">Your Role</p>
                        </div>
                        <div class="card-icon green">👤</div>
                    </div>
                    <div class="card-footer">
                        <span class="badge badge-success">Viewer</span>
                    </div>
                </div>
            </div>

            <!-- Teams Section -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2 class="section-title">Teams</h2>
                    <a href="teams_list.php" class="section-action">View All</a>
                </div>

                <?php if (mysqli_num_rows($teams) > 0): ?>
                    <ul class="item-list">
                        <?php while ($team = mysqli_fetch_assoc($teams)): ?>
                            <li class="list-item">
                                <div>
                                    <div class="item-name"><?php echo htmlspecialchars($team['name']); ?></div>
                                    <div class="item-meta">
                                        Coach: <?php echo htmlspecialchars($team['coach'] ?: 'Not assigned'); ?> •
                                        Created <?php echo date('M d, Y', strtotime($team['created_at'])); ?>
                                    </div>
                                </div>
                                <span class="badge badge-info">Team</span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🏐</div>
                        <p class="empty-text">No teams available yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Players Section -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2 class="section-title">Players</h2>
                    <a href="players_list.php" class="section-action">View All</a>
                </div>

                <?php if (mysqli_num_rows($players) > 0): ?>
                    <ul class="item-list">
                        <?php while ($player = mysqli_fetch_assoc($players)): ?>
                            <li class="list-item">
                                <div>
                                    <div class="item-name">
                                        <?php echo htmlspecialchars($player['first_name'] . ' ' . $player['last_name']); ?>
                                    </div>
                                    <div class="item-meta">
                                        <?php if ($player['position']): ?>
                                            Position: <?php echo htmlspecialchars($player['position']); ?> •
                                        <?php endif; ?>
                                        Team: <?php echo htmlspecialchars($player['team_name'] ?: 'Unassigned'); ?>
                                    </div>
                                </div>
                                <span class="badge badge-success">Player</span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">👥</div>
                        <p class="empty-text">No players available yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>