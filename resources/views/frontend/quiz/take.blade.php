<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taking Quiz: {{ $quiz->title }} | Elitepross</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/logo.png') }}" type="image/x-icon">
    @toastifyCss

    <!-- Include all necessary stylesheets -->
    <!-- Boostrap-5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Fontawesome Link -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Font Link -->
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Sora:wght@100..800&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Animate Css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/animate.css') }}">
    <!-- Owl carosal -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('frontend/assets/plugins/owl-carousel/owl.carousel.min.css') }}">
    <!-- Main CSS Link -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/responsive.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Quiz System CSS -->
    <link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}?v={{ time() }}">
    @stack('style')
</head>
<body class="quiz-fullscreen-body">
<div class="quiz-taking-interface">
    <!-- Top Header -->
    <div class="quiz-top-header">
        <div class="quiz-course-info">
            <h1 class="course-title">{{ $quiz->title }}</h1>
            <p class="course-updated">Updated on: {{ $quiz->updated_at->format('M d, Y') }}</p>
        </div>

        @if($remainingTime !== null)
            <div class="quiz-timer-circle">
                <div class="timer-circle">
                    <span class="timer-text" id="time-remaining">{{ gmdate('i:s', $remainingTime) }}</span>
                </div>
                <p class="timer-label">Time remaining</p>
            </div>
        @endif
    </div>

    <!-- Main Quiz Layout -->
    <div class="quiz-main-layout">

        <!-- Left Content Area -->
        <div class="quiz-content-area">
            <form id="quiz-form" action="{{ route('quiz.submit', [$quiz->id, $attempt->id]) }}" method="POST">
                @csrf

                @foreach($questions as $index => $question)
                    <div class="question-slide" data-question-id="{{ $question['id'] }}" data-question-number="{{ $index + 1 }}" style="{{ $index === 0 ? 'display: block;' : 'display: none;' }}">
                        <!-- Question Header -->
                        <div class="question-header-section">
                            <h2 class="question-title">Question {{ $index + 1 }}</h2>
                        </div>

                        <!-- Question Text -->
                        <div class="question-text-section">
                            <p class="question-description">{{ $question['question'] }}</p>
                        </div>

                        <!-- Answer Options -->
                        <div class="answer-options-section">

                            @php
                                $answerLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
                            @endphp

                            @if($question['type'] === 'multiple_choice')
                                @foreach($question['answers'] as $answerIndex => $answer)
                                    <div class="quiz-answer-choice" data-answer-id="{{ $answer['id'] }}">
                                        <input type="radio"
                                               name="answers[{{ $question['id'] }}]"
                                               value="{{ $answer['id'] }}"
                                               id="answer_{{ $question['id'] }}_{{ $answer['id'] }}"
                                               class="answer-radio-input">
                                        <label for="answer_{{ $question['id'] }}_{{ $answer['id'] }}" class="answer-choice-label">
                                            <div class="answer-letter-circle">
                                                <span class="answer-letter">{{ $answerLabels[$answerIndex] ?? ($answerIndex + 1) }}</span>
                                            </div>
                                            <div class="answer-choice-text">{{ $answer['answer'] }}</div>
                                        </label>
                                    </div>
                                @endforeach
                            @elseif($question['type'] === 'true_false')
                                @foreach($question['answers'] as $answerIndex => $answer)
                                    <div class="quiz-answer-choice" data-answer-id="{{ $answer['id'] }}">
                                        <input type="radio"
                                               name="answers[{{ $question['id'] }}]"
                                               value="{{ $answer['id'] }}"
                                               id="answer_{{ $question['id'] }}_{{ $answer['id'] }}"
                                               class="answer-radio-input">
                                        <label for="answer_{{ $question['id'] }}_{{ $answer['id'] }}" class="answer-choice-label">
                                            <div class="answer-letter-circle">
                                                <span class="answer-letter">{{ $answerLabels[$answerIndex] ?? ($answerIndex + 1) }}</span>
                                            </div>
                                            <div class="answer-choice-text">{{ $answer['answer'] }}</div>
                                        </label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </form>

            <!-- Bottom Navigation -->
            <div class="quiz-bottom-navigation">
                <button type="button" class="quiz-nav-btn quiz-prev-btn" id="prev-question" onclick="previousQuestion()">
                    <i class="fas fa-chevron-left"></i> Previous
                </button>

                <button type="button" class="quiz-nav-btn quiz-next-btn" id="next-question" onclick="nextQuestion()">
                    Next <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>


        <!-- Right Sidebar -->
        <div class="quiz-right-sidebar">
            <!-- Question Progress Header -->
            <div class="sidebar-header">
                <span class="question-progress">Question 1/{{ count($questions) }}</span>
                <button class="help-btn">
                    <i class="fas fa-question-circle"></i> Need Help
                </button>
            </div>

            <!-- Questions Grid -->
            <div class="questions-navigation-grid">
                @foreach($questions as $index => $question)
                    <button type="button"
                            class="grid-question-btn {{ $index === 0 ? 'current' : '' }}"
                            data-question="{{ $index + 1 }}"
                            onclick="goToQuestion({{ $index + 1 }})">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>

            <!-- Flag Question -->
            <div class="flag-question-section">
                <button type="button" class="flag-question-btn" id="flag-question">
                    <i class="fas fa-flag"></i> Flag Question
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="quiz-action-buttons">
                <button type="button" class="save-quiz-btn" onclick="saveProgress()">
                    Save Quiz
                </button>

                <button type="button" class="submit-quiz-btn" id="submit-quiz">
                    Submit Quiz
                </button>
            </div>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="submitModal" tabindex="-1" role="dialog" aria-labelledby="submitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content quiz-glass-card">
            <div class="modal-header">
                <h5 class="modal-title quiz-section-title" id="submitModalLabel">Submit Quiz</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeSubmitModal()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to submit your quiz?</p>
                <div class="submission-summary">
                    <div class="summary-item">
                        <span>Total Questions:</span>
                        <span>{{ count($questions) }}</span>
                    </div>
                    <div class="summary-item">
                        <span>Answered Questions:</span>
                        <span id="modal-answered-count">0</span>
                    </div>
                    <div class="summary-item">
                        <span>Unanswered Questions:</span>
                        <span id="modal-unanswered-count">{{ count($questions) }}</span>
                    </div>
                </div>
                <div class="alert alert-warning" id="unanswered-warning" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    You have unanswered questions. They will be marked as incorrect.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="quiz-btn quiz-btn-secondary" onclick="closeSubmitModal()">
                    <i class="fas fa-arrow-left"></i> Continue Quiz
                </button>
                <button type="button" class="quiz-btn quiz-btn-lg" onclick="confirmSubmit()">
                    <i class="fas fa-check"></i> Submit Quiz
                </button>
            </div>
        </div>
    </div>
</div>

@push('style')
<style>
/* Full-screen quiz layout */
.quiz-fullscreen-body {
    margin: 0;
    padding: 0;
    background: #f8fafc;
    min-height: 100vh;
    overflow-x: hidden;
}

.quiz-taking-interface {
    min-height: 100vh;
    background: #f8fafc;
    padding: 0;
}

/* Enhanced question navigation with answered state */
.grid-question-btn.answered {
    background: linear-gradient(135deg, #10b981, #059669) !important;
    border-color: #10b981 !important;
    color: white !important;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3) !important;
}

/* Fix submit quiz button text wrapping */
.submit-quiz-btn {
    white-space: nowrap !important;
    min-width: 140px !important;
    padding: 14px 24px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
}

/* Ensure save quiz button works properly */
.save-quiz-btn {
    white-space: nowrap !important;
    min-width: 120px !important;
    padding: 14px 20px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
}

/* Additional fullscreen optimizations */
.quiz-top-header {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(145, 68, 255, 0.2);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.quiz-main-layout {
    min-height: calc(100vh - 120px);
}

/* Responsive adjustments for fullscreen */
@media (max-width: 768px) {
    .submit-quiz-btn,
    .save-quiz-btn {
        min-width: 100px !important;
        padding: 12px 16px !important;
        font-size: 0.9rem !important;
    }
}

.quiz-taking-page {
    background: #f8fafc;
    min-height: 100vh;
    padding-top: 0;
}

.quiz-header-bar {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(145, 68, 255, 0.2);
    padding: 1rem 0;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.quiz-header-bar .container-fluid {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.quiz-info h2 {
    margin: 0;
    font-size: 1.5rem;
    color: #2d3748;
    font-weight: 700;
}

.attempt-info {
    color: #6b7280;
    font-size: 0.875rem;
    font-weight: 500;
}

.quiz-controls {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.timer-display {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #9144ff;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 700;
    font-size: 1.1rem;
}

.progress-indicator {
    color: #4b5563;
    font-weight: 600;
}

.questions-container {
    padding: 2rem 0;
}

.question-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.question-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.question-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid rgba(145, 68, 255, 0.1);
}

.question-number {
    background: #9144ff;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
}

.question-points {
    background: rgba(145, 68, 255, 0.1);
    color: #9144ff;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.875rem;
}

.question-text {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.answers-container {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.answer-option {
    position: relative;
}

.answer-input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.answer-label {
    display: block;
    padding: 1rem 1.5rem;
    background: rgba(0, 0, 0, 0.02);
    border: 2px solid rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    color: #374151;
}

.answer-label:hover {
    background: rgba(145, 68, 255, 0.05);
    border-color: rgba(145, 68, 255, 0.3);
    transform: translateX(5px);
}

.answer-input:checked + .answer-label {
    background: rgba(145, 68, 255, 0.1);
    border-color: #9144ff;
    color: #9144ff;
    font-weight: 600;
}

.quiz-actions {
    text-align: center;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    margin-top: 2rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.quiz-sidebar {
    position: sticky;
    top: 120px;
}

.question-navigator, .quiz-info-sidebar, .autosave-status {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.question-navigator h5, .quiz-info-sidebar h5 {
    color: #2d3748;
    font-weight: 700;
    margin-bottom: 1rem;
}

.question-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.question-nav-btn {
    width: 40px;
    height: 40px;
    border: 2px solid #e5e7eb;
    background: white;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.question-nav-btn:hover {
    border-color: #9144ff;
    color: #9144ff;
}

.question-nav-btn.answered {
    background: #10b981;
    border-color: #10b981;
    color: white;
}

.question-nav-btn.current {
    background: #9144ff;
    border-color: #9144ff;
    color: white;
}

.nav-legend {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
}

.legend-color {
    width: 16px;
    height: 16px;
    border-radius: 4px;
}

.legend-color.answered { background: #10b981; }
.legend-color.current { background: #9144ff; }
.legend-color.unanswered { background: #e5e7eb; border: 1px solid #d1d5db; }

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.info-item:last-child {
    border-bottom: none;
}

.info-item .label {
    color: #6b7280;
    font-weight: 500;
}

.info-item .value {
    color: #2d3748;
    font-weight: 700;
}

.save-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #6b7280;
}

.btn {
    border-radius: 10px;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #9144ff;
    border: none;
    box-shadow: 0 4px 16px rgba(145, 68, 255, 0.3);
}

.btn-primary:hover {
    background: #7c3aed;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(145, 68, 255, 0.4);
}

.btn-secondary {
    background: #6b7280;
    border: none;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
    color: white;
}

.submission-summary {
    background: rgba(0, 0, 0, 0.02);
    border-radius: 8px;
    padding: 1rem;
    margin: 1rem 0;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.25rem 0;
}

@media (max-width: 768px) {
    .quiz-header-bar .container-fluid {
        flex-direction: column;
        gap: 1rem;
    }
    
    .quiz-controls {
        flex-direction: column;
        gap: 1rem;
    }
    
    .question-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}
</style>
@endpush

@push('script')
<script>
let remainingTime = {{ $remainingTime ?? 'null' }};
let timerInterval;
let autoSaveInterval;
let currentQuestionIndex = 0;
let totalQuestions = {{ count($questions) }};
let savedAnswers = @json($attempt->answers ?? []);

document.addEventListener('DOMContentLoaded', function() {
    // Load saved answers first
    loadSavedAnswers();

    // Initialize timer
    if (remainingTime !== null) {
        startTimer();
    }

    // Initialize auto-save
    startAutoSave();

    // Initialize question tracking
    updateQuestionStatus();

    // Initialize navigation
    updateNavigationButtons();

    // Add event listeners for answer changes
    document.querySelectorAll('.answer-radio-input').forEach(input => {
        input.addEventListener('change', function() {
            updateQuestionStatus();
            markQuestionAsAnswered(this.name.match(/\d+/)[0]);
            updateAnswerSelection(this);
        });
    });

    // Submit form handler
    document.getElementById('submit-quiz').addEventListener('click', function(e) {
        e.preventDefault();
        showSubmitModal();
    });

    // Initialize first question
    showQuestion(1);
});

function startTimer() {
    timerInterval = setInterval(function() {
        remainingTime--;
        
        if (remainingTime <= 0) {
            clearInterval(timerInterval);
            autoSubmitQuiz();
            return;
        }
        
        updateTimerDisplay();
        
        // Warning when 5 minutes left
        if (remainingTime === 300) {
            showTimeWarning('5 minutes remaining!');
        }
        
        // Warning when 1 minute left
        if (remainingTime === 60) {
            showTimeWarning('1 minute remaining!');
        }
    }, 1000);
}

function updateTimerDisplay() {
    const minutes = Math.floor(remainingTime / 60);
    const seconds = remainingTime % 60;
    const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

    document.getElementById('time-remaining').textContent = display;

    // Update sidebar timer if exists
    const sidebarTimer = document.getElementById('sidebar-time-remaining');
    if (sidebarTimer) {
        sidebarTimer.textContent = display;
    }

    // Change color when time is running low
    const timerCircle = document.querySelector('.timer-circle');
    if (timerCircle) {
        if (remainingTime <= 300) { // 5 minutes
            timerCircle.style.borderColor = '#ef4444';
            timerCircle.style.background = 'rgba(239, 68, 68, 0.1)';
            document.querySelector('.timer-text').style.color = '#ef4444';
        } else if (remainingTime <= 600) { // 10 minutes
            timerCircle.style.borderColor = '#f59e0b';
            timerCircle.style.background = 'rgba(245, 158, 11, 0.1)';
            document.querySelector('.timer-text').style.color = '#f59e0b';
        }
    }
}

function showTimeWarning(message) {
    // Create a toast notification
    const toast = document.createElement('div');
    toast.className = 'alert alert-warning position-fixed';
    toast.style.cssText = 'top: 100px; right: 20px; z-index: 1050; min-width: 300px;';
    toast.innerHTML = `
        <i class="fas fa-clock"></i> ${message}
        <button type="button" class="close" onclick="this.parentElement.remove()">
            <span>&times;</span>
        </button>
    `;
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 5000);
}

function autoSubmitQuiz() {
    // Disable beforeunload warning for auto-submission
    window.isSubmittingQuiz = true;
    document.getElementById('quiz-form').submit();
}

function startAutoSave() {
    autoSaveInterval = setInterval(saveProgress, 30000); // Save every 30 seconds
}

function saveProgress() {
    // Show saving indicator
    const saveBtn = document.querySelector('.save-quiz-btn');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    saveBtn.disabled = true;

    const formData = new FormData(document.getElementById('quiz-form'));
    const answers = {};

    for (let [key, value] of formData.entries()) {
        if (key.startsWith('answers[')) {
            const questionId = key.match(/\d+/)[0];
            answers[questionId] = value;
        }
    }

    fetch(`{{ route('quiz.save-progress', [$quiz->id, $attempt->id]) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ answers: answers })
    })
    .then(response => response.json())
    .then(data => {
        updateSaveStatus(data.success);
        // Restore button
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;

        // Show success message
        if (data.success) {
            showToast('Quiz progress saved successfully!', 'success');
        } else {
            showToast('Failed to save quiz progress. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Save error:', error);
        updateSaveStatus(false);
        // Restore button
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
        showToast('Failed to save quiz progress. Please try again.', 'error');
    });
}

function updateSaveStatus(success) {
    const statusElement = document.getElementById('save-status');
    if (statusElement) {
        if (success) {
            statusElement.innerHTML = '<i class="fas fa-check-circle text-success"></i><span>All changes saved</span>';
        } else {
            statusElement.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i><span>Save failed</span>';
        }
    }
}

function showToast(message, type = 'info') {
    if (typeof Toastify !== 'undefined') {
        const colors = {
            success: "linear-gradient(to right, #00b09b, #96c93d)",
            error: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)",
            info: "linear-gradient(to right, #9144ff, #7c3aed)"
        };

        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            style: {
                background: colors[type] || colors.info
            }
        }).showToast();
    }
}

function loadSavedAnswers() {
    if (!savedAnswers || typeof savedAnswers !== 'object') {
        return;
    }

    // Load saved answers into the form
    Object.keys(savedAnswers).forEach(questionId => {
        const answerId = savedAnswers[questionId];
        const radioInput = document.querySelector(`input[name="answers[${questionId}]"][value="${answerId}"]`);

        if (radioInput) {
            radioInput.checked = true;

            // Update visual selection
            updateAnswerSelection(radioInput);
        }
    });

    // Mark all answered questions in navigation and update status
    setTimeout(() => {
        markAllAnsweredQuestions();
        updateQuestionStatus();
    }, 100);
}

function updateQuestionStatus() {
    const answeredCount = document.querySelectorAll('.answer-radio-input:checked').length;
    const totalCount = {{ count($questions) }};

    // Update modal counts
    document.getElementById('modal-answered-count').textContent = answeredCount;
    document.getElementById('modal-unanswered-count').textContent = totalCount - answeredCount;

    // Show/hide warning
    const warning = document.getElementById('unanswered-warning');
    if (answeredCount < totalCount) {
        warning.style.display = 'block';
    } else {
        warning.style.display = 'none';
    }
}

function showQuestion(questionNumber) {
    // Hide all questions
    document.querySelectorAll('.question-slide').forEach(slide => {
        slide.style.display = 'none';
    });

    // Show current question
    const currentSlide = document.querySelector(`[data-question-number="${questionNumber}"]`);
    if (currentSlide) {
        currentSlide.style.display = 'block';
    }

    // Update current question index
    currentQuestionIndex = questionNumber - 1;

    // Update navigation buttons
    updateNavigationButtons();

    // Update question progress
    updateQuestionProgress(questionNumber);

    // Update navigation grid
    updateNavigationGrid(questionNumber);
}

function updateNavigationButtons() {
    const prevBtn = document.getElementById('prev-question');
    const nextBtn = document.getElementById('next-question');

    // Update Previous button
    if (currentQuestionIndex === 0) {
        prevBtn.style.display = 'none';
    } else {
        prevBtn.style.display = 'flex';
    }

    // Update Next button text and functionality
    if (currentQuestionIndex === totalQuestions - 1) {
        nextBtn.textContent = 'Submit Quiz';
        nextBtn.innerHTML = '<i class="fas fa-check"></i> Submit Quiz';
        nextBtn.onclick = function() { showSubmitModal(); };
    } else {
        nextBtn.innerHTML = 'Next <i class="fas fa-chevron-right"></i>';
        nextBtn.onclick = function() { nextQuestion(); };
    }
}

function updateQuestionProgress(questionNumber) {
    const progressElement = document.querySelector('.question-progress');
    if (progressElement) {
        progressElement.textContent = `Question ${questionNumber}/${totalQuestions}`;
    }
}

function updateNavigationGrid(questionNumber) {
    // Update current question indicator
    document.querySelectorAll('.grid-question-btn').forEach(btn => {
        btn.classList.remove('current');
    });

    const currentBtn = document.querySelector(`[data-question="${questionNumber}"]`);
    if (currentBtn) {
        currentBtn.classList.add('current');
    }
}

function previousQuestion() {
    if (currentQuestionIndex > 0) {
        showQuestion(currentQuestionIndex);
    }
}

function nextQuestion() {
    // Check if current question is answered and mark it visually
    const currentQuestionSlide = document.querySelector(`[data-question-number="${currentQuestionIndex + 1}"]`);
    if (currentQuestionSlide) {
        const checkedAnswer = currentQuestionSlide.querySelector('.answer-radio-input:checked');
        if (checkedAnswer) {
            const navBtn = document.querySelector(`[data-question="${currentQuestionIndex + 1}"]`);
            if (navBtn) {
                navBtn.classList.add('answered');
            }
        }
    }

    if (currentQuestionIndex < totalQuestions - 1) {
        showQuestion(currentQuestionIndex + 2);
    }
}

function goToQuestion(questionNumber) {
    showQuestion(questionNumber);
}

function updateAnswerSelection(input) {
    // Remove selected class from all options in this question
    const questionContainer = input.closest('.question-slide');
    questionContainer.querySelectorAll('.quiz-answer-choice').forEach(choice => {
        choice.classList.remove('selected');
    });

    // Add selected class to chosen option
    const selectedChoice = input.closest('.quiz-answer-choice');
    selectedChoice.classList.add('selected');
}

function markQuestionAsAnswered(questionId) {
    // Find the navigation button for this question
    const questionNumber = document.querySelector(`[data-question-id="${questionId}"]`)?.getAttribute('data-question-number');
    if (questionNumber) {
        const navBtn = document.querySelector(`[data-question="${questionNumber}"]`);
        if (navBtn) {
            navBtn.classList.add('answered');
        }
    }
}

function markAllAnsweredQuestions() {
    // Mark all questions with saved answers as answered in navigation
    document.querySelectorAll('.answer-radio-input:checked').forEach(input => {
        const questionSlide = input.closest('.question-slide');
        if (questionSlide) {
            const questionNumber = questionSlide.getAttribute('data-question-number');
            const navBtn = document.querySelector(`[data-question="${questionNumber}"]`);
            if (navBtn) {
                navBtn.classList.add('answered');
            }
        }
    });
}

function showSubmitModal() {
    updateQuestionStatus();
    $('#submitModal').modal('show');
}

function closeSubmitModal() {
    $('#submitModal').modal('hide');
}

function confirmSubmit() {
    $('#submitModal').modal('hide');

    // Clear intervals
    if (timerInterval) clearInterval(timerInterval);
    if (autoSaveInterval) clearInterval(autoSaveInterval);

    // Disable beforeunload warning for intentional submission
    window.isSubmittingQuiz = true;

    // Submit form
    document.getElementById('quiz-form').submit();
}

// Prevent accidental page refresh
window.addEventListener('beforeunload', function(e) {
    // Don't show warning if quiz is being submitted intentionally
    if (window.isSubmittingQuiz) {
        return;
    }

    if (remainingTime > 0) {
        e.preventDefault();
        e.returnValue = 'You have an active quiz. Are you sure you want to leave?';
    }
});
</script>
@endpush

@include('frontend.includes.script')
@stack('script')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if (session('success'))
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #00b09b, #96c93d)"
                }
            }).showToast();
        @endif

        @if (session('error'))
            Toastify({
                text: "{{ session('error') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)"
                }
            }).showToast();
        @endif
    });
</script>

@toastifyJs
</body>
</html>
