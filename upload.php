<?php
// upload.php
// Purpose: Displays the resume upload form for qualified candidates.
require_once 'config.php';

// Validate that user has a session and scored above threshold
if (!isset($_SESSION['correct_answers']) || $_SESSION['correct_answers'] < MIN_CORRECT_ANSWERS) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container fade-in">
        <div class="card">
            <h1>Upload Resume</h1>
            <p class="description">Please upload your latest resume to complete your application.<br>
               <strong>Allowed formats:</strong> PDF, DOC, DOCX. <strong>Max size:</strong> 2MB.</p>
            
            <?php
            // Display error messages if redirected back from process_upload.php
            if (isset($_SESSION['upload_error'])) {
                echo '<div class="error-msg" style="display:block;">' . htmlspecialchars($_SESSION['upload_error']) . '</div>';
                unset($_SESSION['upload_error']);
            }
            
            // Display success message
            if (isset($_SESSION['upload_success'])) {
                echo '<div style="color: var(--success-color); background: #d4edda; padding: 15px; border-radius: 5px; text-align: center; margin-bottom: 20px; font-weight: 600;">' . htmlspecialchars($_SESSION['upload_success']) . '</div>';
                unset($_SESSION['upload_success']);
            }
            ?>
            
            <form action="process_upload.php" method="POST" enctype="multipart/form-data" id="upload-form">
                <div class="file-input-wrapper">
                    <!-- accept attribute helps restrict file types on the client side -->
                    <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" required>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-success">Upload Resume</button>
                    <a href="index.php" class="btn btn-secondary" style="text-decoration:none;">Finish & Exit</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Client-side file size validation
        document.getElementById('upload-form').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('resume');
            if (fileInput.files.length > 0) {
                const fileSize = fileInput.files[0].size / 1024 / 1024; // Convert to MB
                if (fileSize > 2) {
                    alert('File size exceeds the 2 MB limit. Please choose a smaller file.');
                    e.preventDefault(); // Stop submission
                }
            }
        });
    </script>
</body>
</html>
