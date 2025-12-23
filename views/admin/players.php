<?php
require_once '../../config/init.php';
if (!is_admin())
  redirect('../../views/auth/login.php');

$success = '';
$error = '';

// create player
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_player'])) {
  $team_id = $_POST['team_id'] ?: null;
  $first = trim($_POST['first_name']);
  $last = trim($_POST['last_name']);
  $position = trim($_POST['position']);
  $number = (int) $_POST['number'];

  if (empty($first)) {
    $error = 'First name is required';
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO players (team_id, first_name, last_name, position, number) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'isssi', $team_id, $first, $last, $position, $number);
    if (mysqli_stmt_execute($stmt)) {
      $success = 'Player created successfully!';
      log_activity('Create Player', 'Created player: ' . $first . ' ' . $last);
    } else {
      $error = 'Failed to create player';
    }
  }
}

// delete
if (isset($_GET['delete'])) {
  $id = (int) $_GET['delete'];
  $player_query = mysqli_query($conn, "SELECT first_name, last_name FROM players WHERE id = {$id}");
  $player = mysqli_fetch_assoc($player_query);

  mysqli_query($conn, "DELETE FROM players WHERE id = {$id}");
  log_activity('Delete Player', 'Deleted player: ' . ($player['first_name'] ?? '') . ' ' . ($player['last_name'] ?? ''));
  redirect('players.php?deleted=1');
}

if (isset($_GET['deleted'])) {
  $success = 'Player deleted successfully!';
}

$teams = mysqli_query($conn, "SELECT id,name FROM teams ORDER BY name");
$players = mysqli_query($conn, "SELECT p.*, t.name as team_name FROM players p LEFT JOIN teams t ON p.team_id = t.id ORDER BY p.created_at DESC");
$current_page = 'players';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Players - VAMS</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="stylesheet" href="../../assets/css/dashboard.css">
  <style>
    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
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

    .player-number {
      display: inline-block;
      background: var(--gradient-primary);
      color: white;
      padding: 4px 10px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <div class="dashboard-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
      <div class="dashboard-header">
        <h1 class="dashboard-title">Manage Players</h1>
        <p class="dashboard-subtitle">Create and manage volleyball players</p>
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

      <!-- Create Player Form -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">➕ Create New Player</h2>
        </div>

        <form method="post">
          <div class="form-grid">
            <div class="form-group">
              <label for="team_id">Team</label>
              <div class="input-wrapper">
                <select id="team_id" name="team_id">
                  <option value="">-- No Team --</option>
                  <?php
                  mysqli_data_seek($teams, 0); // Reset pointer
                  while ($t = mysqli_fetch_assoc($teams)):
                    ?>
                    <option value="<?php echo $t['id']; ?>">
                      <?php echo htmlspecialchars($t['name']); ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="first_name">First Name *</label>
              <div class="input-wrapper">
                <input type="text" id="first_name" name="first_name" placeholder="Enter first name" required autofocus>
              </div>
            </div>

            <div class="form-group">
              <label for="last_name">Last Name</label>
              <div class="input-wrapper">
                <input type="text" id="last_name" name="last_name" placeholder="Enter last name">
              </div>
            </div>

            <div class="form-group">
              <label for="position">Position</label>
              <div class="input-wrapper">
                <input type="text" id="position" name="position" placeholder="e.g., Setter, Libero">
              </div>
            </div>

            <div class="form-group">
              <label for="number">Jersey Number</label>
              <div class="input-wrapper">
                <input type="number" id="number" name="number" placeholder="Enter number" min="0" max="99">
              </div>
            </div>
          </div>

          <button type="submit" name="create_player" style="margin-top: var(--spacing-md);">
            Create Player
          </button>
        </form>
      </div>

      <!-- Players List -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">👥 Players List</h2>
          <span class="badge badge-info"><?php echo mysqli_num_rows($players); ?> Players</span>
        </div>

        <?php if (mysqli_num_rows($players) > 0): ?>
          <div style="overflow-x: auto;">
            <table class="data-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Player Name</th>
                  <th>Team</th>
                  <th>Position</th>
                  <th>Number</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = mysqli_fetch_assoc($players)): ?>
                  <tr>
                    <td><strong>#<?php echo $row['id']; ?></strong></td>
                    <td>
                      <strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong>
                    </td>
                    <td><?php echo htmlspecialchars($row['team_name'] ?: 'No Team'); ?></td>
                    <td><?php echo htmlspecialchars($row['position'] ?: '-'); ?></td>
                    <td>
                      <?php if ($row['number']): ?>
                        <span class="player-number">#<?php echo $row['number']; ?></span>
                      <?php else: ?>
                        -
                      <?php endif; ?>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td>
                      <a href="players_edit.php?id=<?php echo $row['id']; ?>" class="action-link">✏️ Edit</a>
                      <a href="players.php?delete=<?php echo $row['id']; ?>" class="action-link delete"
                        onclick="return confirm('Are you sure you want to delete this player?')">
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
            <div class="empty-icon">👥</div>
            <p class="empty-text">No players yet. Create your first player above!</p>
          </div>
        <?php endif; ?>
      </div>
    </main>
  </div>
</body>

</html>