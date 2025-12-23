<?php
// Sidebar Navigation Component
// Usage: include this file in dashboard pages
// Set $current_page variable before including to highlight active page

$user_name = $_SESSION['user']['name'] ?? 'User';
$user_role = $_SESSION['user']['role'] ?? 'user';
$is_admin = ($user_role === 'admin');

// Get first letter for avatar
$avatar_letter = strtoupper(substr($user_name, 0, 1));

// Define navigation items based on role
if ($is_admin) {
    $nav_items = [
        ['icon' => '🏠', 'label' => 'Dashboard', 'url' => 'dashboard.php', 'page' => 'dashboard'],
        ['icon' => '🏐', 'label' => 'Manage Teams', 'url' => 'teams.php', 'page' => 'teams'],
        ['icon' => '👥', 'label' => 'Manage Players', 'url' => 'players.php', 'page' => 'players'],
        ['icon' => '📋', 'label' => 'Activity Logs', 'url' => 'logs.php', 'page' => 'logs'],
        ['icon' => '⚙️', 'label' => 'Settings', 'url' => 'settings.php', 'page' => 'settings'],
    ];
} else {
    $nav_items = [
        ['icon' => '🏠', 'label' => 'Home', 'url' => 'home.php', 'page' => 'home'],
        ['icon' => '🏐', 'label' => 'View Teams', 'url' => 'teams_list.php', 'page' => 'teams'],
        ['icon' => '👥', 'label' => 'View Players', 'url' => 'players_list.php', 'page' => 'players'],
    ];
}

$current_page = $current_page ?? '';
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🏐</div>
        <h1 class="sidebar-title">Volleyball Association</h1>
        <p class="sidebar-subtitle">Management System</p>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($nav_items as $item): ?>
            <a href="<?php echo htmlspecialchars($item['url']); ?>"
                class="nav-item <?php echo ($current_page === $item['page']) ? 'active' : ''; ?>">
                <span class="nav-icon"><?php echo $item['icon']; ?></span>
                <span><?php echo htmlspecialchars($item['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-user">
        <div class="user-info">
            <div class="user-avatar"><?php echo $avatar_letter; ?></div>
            <div class="user-details">
                <p class="user-name"><?php echo htmlspecialchars($user_name); ?></p>
                <p class="user-role"><?php echo ucfirst($user_role); ?></p>
            </div>
        </div>
        <a href="<?php echo $is_admin ? '../../views/auth/logout.php' : '../auth/logout.php'; ?>" class="logout-btn">
            Logout
        </a>
    </div>
</aside>

<button class="mobile-menu-toggle" id="menuToggle" onclick="toggleSidebar()">
    ☰
</button>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (event) {
        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menuToggle');

        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
</script>