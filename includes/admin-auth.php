<?php

// Admin authentication check
function isAdmin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return false;
    }

    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

// Redirect if not admin
function requireAdmin() {
    if (!isAdmin()) {
        // Ensure SITE_URL is defined in your config.php
        header("Location: " . SITE_URL . "/index.php?page=login&redirect=admin&error=access_denied");
        exit;
    }
}

// Check if user is admin or charity admin
function isAdminOrCharityAdmin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return false;
    }

    return isset($_SESSION['user_type']) && ($_SESSION['user_type'] === 'admin' || $_SESSION['user_type'] === 'charity_admin');
}

// Redirect if not admin or charity admin
function requireAdminOrCharityAdmin() {
    if (!isAdminOrCharityAdmin()) {
        header("Location: " . SITE_URL . "/index.php?page=login&redirect=admin&error=access_denied");
        exit;
    }
}

if (!function_exists('isCharityAdmin')) {
    function isCharityAdmin() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            return false;
        }

        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'charity_admin';
    }
}
?>
