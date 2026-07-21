# Candidate Technical Assessment System

## Project Overview
This is a beginner-friendly, core PHP and Vanilla JavaScript based web application designed for candidate assessments. It allows candidates to select multiple programming languages they are proficient in and take a time-bound MCQ test.

## Features
- **Language Selection**: Candidates can select multiple programming languages.
- **Dynamic Questions**: Fetches and shuffles questions dynamically from `questions.json`.
- **Timed Assessment**: Each question has a 60-second countdown timer.
- **Progress Tracking**: Features a visual progress bar and question counter.
- **Answer Persistence**: Answers remain saved when navigating between previous and next questions.
- **Score Calculation**: Automatically calculates the score. If the score is >= 70%, candidates qualify.
- **Resume Upload**: Qualified candidates can upload their resumes (PDF/DOC/DOCX, max 2MB).
- **Session Management**: Prevents direct URL access and secures the user flow using PHP Sessions.

## Folder Structure
```text
Candidate-Assessment-System/
├── index.php             # Landing page & language selection
├── assessment.php        # Assessment UI & Question Loader
├── result.php            # Score calculation & Result display
├── upload.php            # Resume Upload Form UI
├── process_upload.php    # Backend Logic for File Upload
├── style.css             # UI styling & Responsiveness
├── script.js             # Timer, navigation & interactive logic
├── questions.json        # Database of questions
├── config.php            # Global configurations & session setup
├── uploads/              # Folder where resumes are stored
└── README.md             # Project documentation
```

## Requirements
- PHP 7.0 or higher
- XAMPP / WAMP / MAMP (For local server)

## Installation & Run in XAMPP
1. Download and install **XAMPP**.
2. Open the XAMPP Control Panel and start **Apache**.
3. Copy the `Candidate-Assessment-System` folder.
4. Paste it inside the `htdocs` directory: `C:\xampp\htdocs\Candidate-Assessment-System`
5. Open your web browser and go to: `http://localhost/Candidate-Assessment-System/`

## How Sessions Work
PHP sessions (`$_SESSION`) are used to store data temporarily on the server across multiple pages.
- `config.php` starts the session.
- `index.php` saves selected languages.
- `assessment.php` stores the randomized questions list.
- `result.php` stores the final score.
- This prevents users from jumping directly to `result.php` or `upload.php` without taking the test.

## How Question JSON Works
Instead of a database, questions are stored in `questions.json`. 
`assessment.php` reads this file using `file_get_contents()`, decodes it into a PHP array, filters the questions based on the candidate's chosen languages, shuffles them, and serves them.

## How Resume Upload Works
If a candidate qualifies, they get access to `upload.php`. Upon submission, `process_upload.php` checks the file size (<= 2MB) and file extension (pdf, doc, docx). It then moves the file to the `uploads/` directory, renaming it with a timestamp to prevent overwriting (`resume_16382928.pdf`).
