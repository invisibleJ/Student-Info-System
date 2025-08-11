<?php
session_start();          // Start session (required to access it)
session_unset();          // Clear all session variables
session_destroy();        // Destroy the session

// Optional: Delete the session cookie too (for full logout)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect to homepage
header("Location: index.php");
exit();
?>
