<?php
session_start();
require_once __DIR__ . '/db.php';

function is_logged_in()
{
    return isset($_SESSION['user']);
}

function is_admin()
{
    return is_logged_in() && $_SESSION['user']['role'] === 'admin';
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Get setting value from database
function get_setting($key, $default = null)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $key);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            return $row['setting_value'];
        }
    }
    return $default;
}

// Set setting value in database
function set_setting($key, $value)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE setting_value = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sss', $key, $value, $value);
        return mysqli_stmt_execute($stmt);
    }
    return false;
}

// Check if maintenance mode is enabled
function is_maintenance_mode()
{
    return get_setting('maintenance_mode', '0') === '1';
}

// Log user activity
function log_activity($action, $description = '', $user_id = null, $user_name = null)
{
    global $conn;

    // Get user info from session if not provided
    if ($user_id === null && isset($_SESSION['user'])) {
        $user_id = $_SESSION['user']['id'];
        $user_name = $_SESSION['user']['name'];
    }

    // Get IP address
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

    // Get user agent
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    // Insert log
    $stmt = mysqli_prepare($conn, "INSERT INTO activity_logs (user_id, user_name, action, description, ip_address, user_agent) 
                                    VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'isssss', $user_id, $user_name, $action, $description, $ip_address, $user_agent);
        mysqli_stmt_execute($stmt);
    }
}
?>