<?php
// config.php
// Purpose: Stores common configuration settings and initializes sessions.
// How it works: This file is included at the top of every PHP page to ensure settings are consistent.

// Start the session for state management across pages
session_start();

// Define Constants
define('MIN_CORRECT_ANSWERS', 8); // Minimum correct questions to upload resume
define('TIME_PER_QUESTION', 60);     // 60 seconds timer for each question
define('UPLOAD_DIR', __DIR__ . '/uploads/'); // Absolute path to uploads directory

?>
