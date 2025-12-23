<?php
require_once 'config/init.php';

if (is_logged_in()) {
    // Allow logged-in admins full access
    if (is_admin())
        redirect('views/admin/dashboard.php');
    else {
        // Check maintenance mode for regular users
        if (is_maintenance_mode()) {
            // Logout the user and redirect to maintenance
            session_destroy();
            redirect('views/auth/maintenance.php');
        }
        redirect('views/user/home.php');
    }
} else {
    // Not logged in - check maintenance mode
    if (is_maintenance_mode()) {
        redirect('views/auth/maintenance.php');
    }
    redirect('views/auth/login.php');
}
?>