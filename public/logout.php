<?php
/**
 * logout.php
 * Securely logs the user out and redirects to login page
 */

require_once '../includes/init.php';  // This loads session_start(), auth.php, db.php, etc.

// Destroy the entire session (clears user_id, username, role, csrf_token, etc.)
session_unset();
session_destroy();

// Optional: regenerate session ID (extra security – prevents session fixation)
session_start();
session_regenerate_id(true);
session_destroy();

// Redirect to login page (or index.php if you prefer)
header("Location: index.php");
exit;