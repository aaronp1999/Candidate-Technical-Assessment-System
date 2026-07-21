<?php
// result.php
// Purpose: Calculates the score based on submitted answers and displays the result.
require_once 'config.php';

// Prevent direct access without an active assessment session
if (!isset($_SESSION['assessment_questions'])) {
    header("Location: index.php");
    exit();
}

$questions = $_SESSION['assessment_questions'];
// Decode the answers JSON submitted by the hidden form
$answers = isset($_POST['answers']) ? json_decode($_POST['answers'], true) : [];

// Initialize score variables
$total = count($questions);
$correct = 0;
$wrong = 0;
$skipped = 0;

// Calculate score
foreach ($questions as $index => $q) {
    if (isset($answers[$index])) {
        // Compare chosen option index with correct answer index
        if ($answers[$index] == $q['correctAnswer']) {
            $correct++;
        } else {
            $wrong++;
        }
    } else {
        $skipped++; // Question was not answered
    }
}

// Calculate percentage
$percentage = $total > 0 ? round(($correct / $total) * 100, 2) : 0;
$_SESSION['score_percentage'] = $percentage;
$_SESSION['correct_answers'] = $correct;

// Determine if candidate qualifies
$qualified = $correct >= MIN_CORRECT_ANSWERS;

// Optional: Clear assessment questions so they can't simply refresh the result page to retake,
// but we keep score for the upload page.
// unset($_SESSION['assessment_questions']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container fade-in">
        <div class="card">
            <?php if ($qualified): ?>
                <h1 style="color: var(--success-color);">Congratulations!</h1>
                <p class="description">You have successfully passed the assessment and qualified for the next round.</p>
            <?php else: ?>
                <h1 style="color: var(--danger-color);">Assessment Complete</h1>
                <p class="description">Unfortunately, you did not meet the required threshold of <?php echo MIN_CORRECT_ANSWERS; ?> correct answers. Please try again later.</p>
            <?php endif; ?>
            
            <div class="result-stats">
                <div class="stat-box">
                    <h3 style="color: var(--primary-color);"><?php echo $percentage; ?>%</h3>
                    <span>Overall Score</span>
                </div>
                <div class="stat-box">
                    <h3 style="color: var(--success-color);"><?php echo $correct; ?></h3>
                    <span>Correct Answers</span>
                </div>
                <div class="stat-box">
                    <h3 style="color: var(--danger-color);"><?php echo $wrong; ?></h3>
                    <span>Wrong Answers</span>
                </div>
            </div>
            
            <p style="text-align: center; color: #666; font-weight: 500;">
                Skipped Questions: <?php echo $skipped; ?> out of <?php echo $total; ?>
            </p>
            
            <div class="button-group" style="margin-top: 30px;">
                <?php if ($qualified): ?>
                    <a href="upload.php" class="btn btn-success" style="text-decoration:none;">Proceed to Resume Upload</a>
                <?php else: ?>
                    <a href="index.php" class="btn btn-primary" style="text-decoration:none;">Return to Home</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
