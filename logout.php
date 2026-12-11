<?php
// 1. Initialize the session so we can access it
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Unset all of the session variables
$_SESSION = array();

// 3. If it's desired to kill the session, also delete the session cookie.
// Note: This will destroy the session, and not just the session data!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 4. Finally, destroy the session.
session_destroy();

// 5. Start a new session just to hold the flash message
session_start();
require_once __DIR__ . '/includes/flash.php';
set_flash('success', 'You have been successfully logged out.');

// 6. Redirect back to the home page
header('Location: /barber-salon/index.php');
exit;