<?php
// process_upload.php
// Purpose: Handles the server-side logic and validation for resume file upload.
require_once 'config.php';

// Check qualifications and session
if (!isset($_SESSION['correct_answers']) || $_SESSION['correct_answers'] < MIN_CORRECT_ANSWERS) {
    header("Location: index.php");
    exit();
}

// Ensure the request method is POST and a file is attached
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['resume'])) {
    
    $file = $_FILES['resume'];
    $allowed_extensions = ['pdf', 'doc', 'docx'];
    
    // Extract file information
    $file_name = $file['name'];
    $file_size = $file['size'];
    $file_tmp = $file['tmp_name'];
    $file_error = $file['error'];
    
    // Get file extension and convert to lowercase for checking
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Check for standard upload errors (e.g. 0 means success)
    if ($file_error === UPLOAD_ERR_OK) {
        
        // Validate extension
        if (in_array($file_ext, $allowed_extensions)) {
            
            // Validate size (2MB = 2 * 1024 * 1024 bytes)
            if ($file_size <= 2 * 1024 * 1024) {
                
                // Ensure the uploads directory exists
                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0777, true);
                }
                
                // Create a unique filename using timestamp to prevent overwriting
                $new_file_name = 'resume_' . time() . '.' . $file_ext;
                $destination = UPLOAD_DIR . $new_file_name;
                
                // Move the file from temp directory to final destination
                if (move_uploaded_file($file_tmp, $destination)) {
                    $_SESSION['upload_success'] = "Resume uploaded successfully!";
                } else {
                    $_SESSION['upload_error'] = "Server Error: Failed to move uploaded file. Check directory permissions.";
                }
                
            } else {
                $_SESSION['upload_error'] = "File size exceeds the 2MB limit.";
            }
        } else {
            $_SESSION['upload_error'] = "Invalid file type. Only PDF, DOC, and DOCX are allowed.";
        }
    } else {
        // Map common error codes to messages
        if ($file_error === UPLOAD_ERR_INI_SIZE || $file_error === UPLOAD_ERR_FORM_SIZE) {
            $_SESSION['upload_error'] = "File exceeds PHP upload limits.";
        } else {
            $_SESSION['upload_error'] = "Error uploading file. Code: " . $file_error;
        }
    }
} else {
    $_SESSION['upload_error'] = "No file was submitted.";
}

// Redirect back to upload page to display success or error messages
header("Location: upload.php");
exit();
?>
