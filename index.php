<?php
// index.php
// Purpose: Landing page where candidates select their programming languages.
require_once 'config.php';

// Reset session if the user comes back to the index page
session_unset();
session_destroy();
session_start(); // Restart a clean session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Candidate Technical Assessment System">
    <title>Candidate Technical Assessment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container fade-in">
        <div class="card">
            <h1>Candidate Technical Assessment</h1>
            <p class="description">Welcome! Please select the programming languages you are proficient in to begin your assessment.</p>
            
            <form action="assessment.php" method="POST" id="start-form">
                <div class="language-grid">
                    <?php
                    // List of available programming languages
                    $languages = ['Java', 'JavaScript', 'Python', 'PHP', 'C', 'C++', 'HTML', 'CSS', 'SQL'];
                    
                    // Generate checkboxes dynamically
                    foreach ($languages as $lang) {
                        echo '<label class="checkbox-label">';
                        echo '<input type="checkbox" name="languages[]" value="' . $lang . '">';
                        echo '<span>' . $lang . '</span>';
                        echo '</label>';
                    }
                    ?>
                </div>
                
                <div class="error-msg" id="lang-error">Please select at least one language to proceed.</div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary" id="btn-start">Start Assessment</button>
                    <button type="reset" class="btn btn-secondary">Reset Choices</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Form Validation to ensure at least one language is checked
        document.getElementById('start-form').addEventListener('submit', function(e) {
            const checkboxes = document.querySelectorAll('input[name="languages[]"]:checked');
            if(checkboxes.length === 0) {
                e.preventDefault(); // Prevent form submission
                document.getElementById('lang-error').style.display = 'block';
            }
        });

        // Hide error message when a checkbox is clicked
        document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            cb.addEventListener('change', () => {
                document.getElementById('lang-error').style.display = 'none';
            });
        });
        
        // Hide error message on form reset
        document.getElementById('start-form').addEventListener('reset', () => {
            document.getElementById('lang-error').style.display = 'none';
        });
    </script>
</body>
</html>
