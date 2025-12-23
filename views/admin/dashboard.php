<?php
require_once '../../config/init.php';
if (!is_admin())
  redirect('../../views/auth/login.php');

// Get statistics
$teams_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM teams");
$players_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM players");
$matches_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM matches");

$total_teams = mysqli_fetch_assoc($teams_result)['count'];
$total_players = mysqli_fetch_assoc($players_result)['count'];
$total_matches = mysqli_fetch_assoc($matches_result)['count'];

// Get recent teams
$recent_teams = mysqli_query($conn, "SELECT name, coach, created_at FROM teams ORDER BY created_at DESC LIMIT 5");

$current_page = 'dashboard';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - VAMS</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>
  <div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
      <div class="dashboard-header">
        <h1 class="dashboard-title">Admin Dashboard</h1>
        <p class="dashboard-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>! Here's
          what's happening today.</p>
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
            <a href="teams.php" class="card-link">Manage Teams →</a>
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
            <a href="players.php" class="card-link">Manage Players →</a>
          </div>
        </div>

        <div class="dashboard-card">
          <div class="card-header">
            <div>
              <h3 class="card-value"><?php echo $total_matches; ?></h3>
              <p class="card-label">Total Matches</p>
            </div>
            <div class="card-icon yellow">🏆</div>
          </div>
          <div class="card-footer">
            <span class="card-link" style="color: #9CA3AF; cursor: default;">Coming Soon</span>
          </div>
        </div>

        <div class="dashboard-card">
          <div class="card-header">
            <div>
              <h3 class="card-value">
                <?php echo ($total_teams > 0 && $total_players > 0) ? '✓' : '!'; ?>
              </h3>
              <p class="card-label">System Status</p>
            </div>
            <div class="card-icon green">⚙️</div>
          </div>
          <div class="card-footer">
            <span
              class="badge <?php echo ($total_teams > 0 && $total_players > 0) ? 'badge-success' : 'badge-warning'; ?>">
              <?php echo ($total_teams > 0 && $total_players > 0) ? 'Active' : 'Setup Required'; ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Quick Actions Section -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">Quick Actions</h2>
        </div>
        <div class="quick-actions">
          <a href="teams.php?action=add" class="action-btn">
            <span class="action-icon">➕</span>
            <span>Add New Team</span>
          </a>
          <a href="players.php?action=add" class="action-btn">
            <span class="action-icon">👤</span>
            <span>Add New Player</span>
          </a>
          <a href="teams.php" class="action-btn">
            <span class="action-icon">📋</span>
            <span>View All Teams</span>
          </a>
          <a href="players.php" class="action-btn">
            <span class="action-icon">📊</span>
            <span>View All Players</span>
          </a>
        </div>
      </div>

      <!-- Recent Teams Section -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">Recent Teams</h2>
          <a href="teams.php" class="section-action">View All</a>
        </div>

        <?php if (mysqli_num_rows($recent_teams) > 0): ?>
          <ul class="item-list">
            <?php while ($team = mysqli_fetch_assoc($recent_teams)): ?>
              <li class="list-item">
                <div>
                  <div class="item-name"><?php echo htmlspecialchars($team['name']); ?></div>
                  <div class="item-meta">
                    Coach: <?php echo htmlspecialchars($team['coach'] ?: 'Not assigned'); ?> •
                    Added <?php echo date('M d, Y', strtotime($team['created_at'])); ?>
                  </div>
                </div>
                <span class="badge badge-info">Team</span>
              </li>
            <?php endwhile; ?>
          </ul>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon">🏐</div>
            <p class="empty-text">No teams yet. Create your first team to get started!</p>
            <a href="teams.php?action=add" class="section-action">Add Team</a>
          </div>
        <?php endif; ?>
      </div>
    </main>
  </div>
</body>

</html>