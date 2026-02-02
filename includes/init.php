<?php
// includes/init.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Correct paths (assuming your folder structure is):
// library/
// ├── config/
// │   └── db.php
// ├── includes/
// │   ├── init.php
// │   ├── functions.php
// │   ├── auth.php
// │   ├── header.php
// │   └── footer.php
// └── public/
//     └── (all .php files like index.php, add.php, etc.)

require_once __DIR__ . '/../config/db.php';     // ← fixed: go up one level to config/
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';