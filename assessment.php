<?php
// assessment.php
// Purpose: Handles fetching questions, rendering the assessment UI, and passing data to JS.
require_once 'config.php';

// Check if user arrived via POST from the landing page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['languages'])) {
    $_SESSION['selected_languages'] = $_POST['languages'];
    
    // Load all questions from JSON file
    $json_data = file_get_contents('questions.json');
    // Strip UTF-8 BOM if present (often added by Windows tools like PowerShell)
    $json_data = preg_replace('/^\xEF\xBB\xBF/', '', $json_data);
    $all_questions = json_decode($json_data, true);
    
    if (!$all_questions) {
        die("Error: Failed to load questions database.");
    }

    $selected_questions = [];
    
    // In a real scenario, we might want to ensure we have enough questions.
    // We'll pick 10 questions per language to match requested "minimum 10 questions".
    $num_per_lang = 10; 
    
    foreach ($_SESSION['selected_languages'] as $lang) {
        // Filter questions by language
        $lang_questions = array_filter($all_questions, function($q) use ($lang) {
            return strcasecmp($q['language'], $lang) === 0;
        });
        
        // Shuffle to get random questions
        shuffle($lang_questions);
        
        // Pick the required amount (or all if less than required)
        $picked = array_slice($lang_questions, 0, $num_per_lang);
        $selected_questions = array_merge($selected_questions, $picked);
    }
    
    // Shuffle the final combined list so languages are mixed
    shuffle($selected_questions);
    
    // Store in session
    $_SESSION['assessment_questions'] = $selected_questions;
    $_SESSION['start_time'] = time();
    
} elseif (!isset($_SESSION['assessment_questions'])) {
    // If accessed directly without submitting languages or existing session, redirect to home
    header("Location: index.php");
    exit();
}

// Convert questions array to JSON string to be used by JavaScript
$questions_json = json_encode($_SESSION['assessment_questions']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Loading Screen -->
    <div id="loading-spinner" class="spinner-container" style="margin-top: 20vh;">
        <div class="spinner"></div>
        <h2 style="color: #555;">Preparing Your Assessment...</h2>
    </div>

    <!-- Assessment UI (Hidden by default, shown by JS) -->
    <div class="container fade-in" id="assessment-container" style="display: none;">
        <div class="card">
            <div class="assessment-header">
                <div class="question-counter">Question: <span id="current-q-num">1</span> / <span id="total-q-num">10</span></div>
                <div class="current-language">Subject: <span id="q-lang" style="color: var(--primary-color);">JavaScript</span></div>
                <div class="timer" style="color: var(--danger-color);">Time Left: <span id="time-left">60</span>s</div>
            </div>
            
            <div class="progress-bar-container">
                <div class="progress-bar" id="progress-bar"></div>
            </div>
            
            <div class="question-body">
                <h2 id="question-text">Loading question...</h2>
                <div class="options" id="options-container">
                    <!-- Radio button options will be injected here by JS -->
                </div>
            </div>
            
            <div class="assessment-footer">
                <button class="btn btn-secondary" id="btn-prev" disabled>Previous</button>
                <button class="btn btn-primary" id="btn-next">Next</button>
                <button class="btn btn-success" id="btn-submit" style="display:none;">Submit Test</button>
            </div>
        </div>
    </div>
    
    <!-- Hidden form used to submit answers to result.php -->
    <form id="submit-form" action="result.php" method="POST" style="display:none;">
        <input type="hidden" name="answers" id="answers-input">
    </form>

    <script>
        // Pass PHP variables to JavaScript
        const TIME_PER_QUESTION = <?php echo TIME_PER_QUESTION; ?>;
        const questions = <?php echo $questions_json; ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>
