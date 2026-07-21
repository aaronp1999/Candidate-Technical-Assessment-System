// script.js

let currentIndex = 0;
let answers = {}; // Store selected answers (key: question index, value: option index)
let timer;
let timeLeft = 0; // Will be set from PHP config via global variable

window.onload = () => {
    // Check if questions are loaded and we are on the assessment page
    if (typeof questions !== 'undefined' && questions.length > 0) {
        // Simulate a brief loading state for a professional feel
        setTimeout(() => {
            document.getElementById('loading-spinner').style.display = 'none';
            document.getElementById('assessment-container').style.display = 'block';
            loadQuestion(0);
        }, 1000);
    }
};

/**
 * Loads a question into the UI based on the current index
 */
function loadQuestion(index) {
    // Clear previous timer to prevent overlapping intervals
    clearInterval(timer);
    
    const q = questions[index];
    
    // Update header information
    document.getElementById('current-q-num').innerText = index + 1;
    document.getElementById('total-q-num').innerText = questions.length;
    document.getElementById('q-lang').innerText = q.language;
    document.getElementById('question-text').innerText = q.question;
    
    // Update progress bar
    const progress = (index / questions.length) * 100;
    document.getElementById('progress-bar').style.width = progress + '%';
    
    // Render options
    const optionsContainer = document.getElementById('options-container');
    optionsContainer.innerHTML = ''; // Clear old options
    
    q.options.forEach((opt, i) => {
        const label = document.createElement('label');
        label.className = 'option-label';
        
        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'option';
        radio.value = i;
        
        // Restore previously selected answer if it exists
        if (answers[index] === i) {
            radio.checked = true;
        }
        
        // Save answer on change
        radio.addEventListener('change', () => {
            answers[index] = i;
        });
        
        // Append elements
        label.appendChild(radio);
        const span = document.createElement('span');
        span.innerText = opt;
        label.appendChild(span);
        
        optionsContainer.appendChild(label);
    });
    
    // Update button states
    document.getElementById('btn-prev').disabled = (index === 0);
    
    if (index === questions.length - 1) {
        document.getElementById('btn-next').style.display = 'none';
        document.getElementById('btn-submit').style.display = 'inline-block';
    } else {
        document.getElementById('btn-next').style.display = 'inline-block';
        document.getElementById('btn-submit').style.display = 'none';
    }
    
    // Start timer for the current question
    timeLeft = typeof TIME_PER_QUESTION !== 'undefined' ? TIME_PER_QUESTION : 60;
    document.getElementById('time-left').innerText = timeLeft;
    timer = setInterval(countdown, 1000);
}

/**
 * Handles the countdown logic
 */
function countdown() {
    timeLeft--;
    document.getElementById('time-left').innerText = timeLeft;
    
    if (timeLeft <= 0) {
        clearInterval(timer);
        goNext(); // Auto-move when time is up
    }
}

/**
 * Navigates to the next question or submits if it's the last one
 */
function goNext() {
    if (currentIndex < questions.length - 1) {
        currentIndex++;
        loadQuestion(currentIndex);
    } else {
        submitTest(); // Auto-submit on last question if timer runs out
    }
}

// Event Listeners for Navigation Buttons
document.getElementById('btn-next')?.addEventListener('click', () => {
    goNext();
});

document.getElementById('btn-prev')?.addEventListener('click', () => {
    if (currentIndex > 0) {
        currentIndex--;
        loadQuestion(currentIndex);
    }
});

document.getElementById('btn-submit')?.addEventListener('click', () => {
    const answeredCount = Object.keys(answers).length;
    
    // Validation warning if not all questions are answered
    if (answeredCount < questions.length) {
        if (!confirm('You have unanswered questions. Are you sure you want to submit?')) {
            return;
        }
    } else {
        if (!confirm('Are you ready to submit your assessment?')) {
            return;
        }
    }
    submitTest();
});

/**
 * Submits the final answers to the server
 */
function submitTest() {
    clearInterval(timer);
    
    // Populate the hidden input with JSON stringified answers
    document.getElementById('answers-input').value = JSON.stringify(answers);
    
    // Submit the form to result.php
    document.getElementById('submit-form').submit();
}

// Prevent accidental navigation away from the assessment
window.addEventListener('beforeunload', (e) => {
    const container = document.getElementById('assessment-container');
    // Only warn if the assessment is currently visible
    if (container && container.style.display !== 'none') {
        e.preventDefault();
        e.returnValue = 'Are you sure you want to leave? Your progress will be lost.';
    }
});
