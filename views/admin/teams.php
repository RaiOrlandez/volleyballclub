<?php
require_once '../../config/init.php';
if (!is_admin())
  redirect('../../views/auth/login.php');

$success = '';
$error = '';

// handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_team'])) {
  $name = trim($_POST['name']);
  $coach = trim($_POST['coach']);

  if (empty($name)) {
    $error = 'Team name is required';
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO teams (name, coach) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, 'ss', $name, $coach);
    if (mysqli_stmt_execute($stmt)) {
      $success = 'Team created successfully!';
      log_activity('Create Team', 'Created team: ' . $name);
    } else {
      $error = 'Failed to create team';
    }
  }
}

// handle delete
if (isset($_GET['delete'])) {
  $id = (int) $_GET['delete'];
  $team_query = mysqli_query($conn, "SELECT name FROM teams WHERE id = {$id}");
  $team = mysqli_fetch_assoc($team_query);

  mysqli_query($conn, "DELETE FROM teams WHERE id = {$id}");
  log_activity('Delete Team', 'Deleted team: ' . ($team['name'] ?? 'Unknown'));
  redirect('teams.php?deleted=1');
}

if (isset($_GET['deleted'])) {
  $success = 'Team deleted successfully!';
}

$teams = mysqli_query($conn, "SELECT * FROM teams ORDER BY created_at DESC");
$current_page = 'teams';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Teams - VAMS</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="stylesheet" href="../../assets/css/dashboard.css">
  <style>
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--spacing-md);
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: var(--radius-lg);
      overflow: hidden;
    }

    .data-table th {
      background: linear-gradient(135deg, #004E89 0%, #003A6B 100%);
      color: white;
      padding: 14px 12px;
      text-align: left;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
    }

    .data-table td {
      padding: 12px;
      border-bottom: 1px solid #E5E7EB;
    }

    .data-table tr:hover {
      background: #F9FAFB;
    }

    .action-link {
      color: var(--primary-blue);
      text-decoration: none;
      font-weight: 600;
      margin-right: 12px;
      transition: color 0.3s ease;
    }

    .action-link:hover {
      color: var(--primary-orange);
    }

    .action-link.delete {
      color: #DC2626;
    }

    .action-link.delete:hover {
      color: #B91C1C;
    }
  </style>
</head>

<body>
  <div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
      <div class="dashboard-header">
        <h1 class="dashboard-title">Manage Teams</h1>
        <p class="dashboard-subtitle">Create and manage volleyball teams</p>
      </div>

      <?php if ($success): ?>
        <div class="success-message"
          style="background: #D1FAE5; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">
          ✅ <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="error-message"
          style="background: #FEE2E2; color: #DC2626; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #DC2626;">
          ❌ <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <!-- Create Team Form -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">➕ Create New Team</h2>
        </div>

        <form method="post">
          <div class="form-grid">
            <div class="form-group">
              <label for="name">Team Name *</label>
              <div class="input-wrapper">
                <input type="text" id="name" name="name" placeholder="Enter team name" required autofocus>
              </div>
            </div>

            <div class="form-group">
              <label for="coach">Coach Name</label>
              <div class="input-wrapper">
                <input type="text" id="coach" name="coach" placeholder="Enter coach name">
              </div>
            </div>
          </div>

          <button type="submit" name="create_team" style="margin-top: var(--spacing-md);">
            Create Team
          </button>
        </form>
      </div>

      <!-- Teams List -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">🏐 Teams List</h2>
          <span class="badge badge-info"><?php echo mysqli_num_rows($teams); ?> Teams</span>
        </div>

        <?php if (mysqli_num_rows($teams) > 0): ?>
          <div style="overflow-x: auto;">
            <table class="data-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Team Name</th>
                  <th>Coach</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = mysqli_fetch_assoc($teams)): ?>
                  <tr>
                    <td><strong>#<?php echo $row['id']; ?></strong></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['coach'] ?: 'Not assigned'); ?></td>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td>
                      <a href="teams_edit.php?id=<?php echo $row['id']; ?>" class="action-link">✏️ Edit</a>
                      <a href="teams.php?delete=<?php echo $row['id']; ?>" class="action-link delete"
                        onclick="return confirm('Are you sure you want to delete this team?')">
                        🗑️ Delete
                      </a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon">🏐</div>
            <p class="empty-text">No teams yet. Create your first team above!</p>
          </div>
        <?php endif; ?>
      </div>
    </main>
  </div>
</body>

</html>