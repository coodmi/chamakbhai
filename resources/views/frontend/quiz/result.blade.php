@extends('frontend.master')

@section('title', 'Quiz Results: ' . $quiz->title)

@section('content')
<div class="quiz-results-page quiz-page-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Results Header -->
                <div class="quiz-info-card quiz-fade-in">
                    <div class="quiz-section-header">
                        <div class="quiz-progress-header">
                            <h1 class="quiz-title">{{ $quiz->title }} - Results</h1>
                            <div class="quiz-status-badge {{ $attempt->is_passed ? 'quiz-status-completed' : 'quiz-status-failed' }}">
                                <i class="fas fa-{{ $attempt->is_passed ? 'check-circle' : 'times-circle' }}"></i>
                                {{ $attempt->is_passed ? 'Passed' : 'Failed' }}
                            </div>
                        </div>
                    </div>

                    <div class="quiz-text-block">
                        <p class="quiz-description">
                            {{ $attempt->is_passed ? 'Congratulations! You have successfully passed the quiz!' : 'You need to score at least ' . $quiz->passing_score . '% to pass this quiz.' }}
                        </p>
                    </div>

                    <div class="quiz-info-stats">
                        <div class="quiz-stat-item">
                            <div class="quiz-stat-value">{{ $attempt->score }}%</div>
                            <div class="quiz-stat-label">Your Score</div>
                        </div>
                        <div class="quiz-stat-item">
                            <div class="quiz-stat-value">{{ $quiz->passing_score }}%</div>
                            <div class="quiz-stat-label">Required</div>
                        </div>
                        <div class="quiz-stat-item">
                            <div class="quiz-stat-value">{{ $attempt->attempt_number }}</div>
                            <div class="quiz-stat-label">Attempt</div>
                        </div>
                    </div>
                </div>

                <div class="quiz-main-content">
                    <!-- Results Summary -->
                    <div class="quiz-content-area">
                        <div class="quiz-info-card quiz-fade-in">
                            <div class="quiz-section-header">
                                <h3 class="quiz-section-title">Quiz Summary</h3>
                            </div>

                            <div class="quiz-info-stats">
                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $attempt->total_questions }}</div>
                                    <div class="quiz-stat-label">Total Questions</div>
                                </div>

                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $attempt->correct_answers }}</div>
                                    <div class="quiz-stat-label">Correct Answers</div>
                                </div>

                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $attempt->total_questions - $attempt->correct_answers }}</div>
                                    <div class="quiz-stat-label">Incorrect Answers</div>
                                </div>

                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $attempt->getFormattedTimeTaken() }}</div>
                                    <div class="quiz-stat-label">Time Taken</div>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="score-progress">
                                <div class="progress-label">
                                    <span>Score Progress</span>
                                    <span>{{ $attempt->score }}% / {{ $quiz->passing_score }}%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar {{ $attempt->is_passed ? 'bg-success' : 'bg-danger' }}" 
                                         style="width: {{ min($attempt->score, 100) }}%"></div>
                                    @if($quiz->passing_score < 100)
                                        <div class="passing-line" style="left: {{ $quiz->passing_score }}%"></div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Results -->
                        @if($detailedResults && $quiz->show_results_immediately)
                            <div class="detailed-results-card">
                                <h3>Detailed Results</h3>
                                
                                <div class="results-list">
                                    @foreach($detailedResults as $index => $result)
                                        <div class="result-item {{ $result['is_correct'] ? 'correct' : 'incorrect' }}">
                                            <div class="result-header">
                                                <div class="question-info">
                                                    <span class="question-number">{{ $index + 1 }}</span>
                                                    <span class="result-icon">
                                                        @if($result['is_correct'])
                                                            <i class="fas fa-check-circle text-success"></i>
                                                        @else
                                                            <i class="fas fa-times-circle text-danger"></i>
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="points-info">
                                                    <span class="points-earned">{{ $result['points_earned'] }}</span>
                                                    <span class="points-total">/ {{ $result['points'] }}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="result-content">
                                                <div class="question-text">{{ $result['question'] }}</div>
                                                
                                                <div class="answer-comparison">
                                                    <div class="your-answer">
                                                        <strong>Your Answer:</strong>
                                                        @if(count($result['user_answers']) > 0)
                                                            <ul>
                                                                @foreach($result['user_answers'] as $answer)
                                                                    <li>{{ $answer }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <span class="no-answer">No answer selected</span>
                                                        @endif
                                                    </div>
                                                    
                                                    @if(!$result['is_correct'])
                                                        <div class="correct-answer">
                                                            <strong>Correct Answer:</strong>
                                                            <ul>
                                                                @foreach($result['correct_answers'] as $answer)
                                                                    <li>{{ $answer }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar -->
                    <div class="quiz-sidebar">
                        <!-- Next Steps -->
                        <div class="quiz-progress-section quiz-fade-in">
                            <div class="quiz-section-header">
                                <h3 class="quiz-section-title">Next Steps</h3>
                            </div>
                            
                            @if($attempt->is_passed)
                                <div class="success-message">
                                    <i class="fas fa-trophy text-warning"></i>
                                    <p>Great job! You have successfully completed this quiz.</p>
                                </div>
                                
                                <div class="action-buttons">
                                    <a href="{{ route('student.course.view', $quiz->course_id) }}"
                                       class="quiz-btn quiz-btn-lg" style="width: 100%;">
                                        <i class="fas fa-arrow-right"></i> Continue Course
                                    </a>
                                </div>
                            @else
                                @if($progress && $progress->canMakeAnotherAttempt())
                                    <div class="retry-message">
                                        <i class="fas fa-redo text-info"></i>
                                        <p>Don't worry! You can try again. You have {{ $progress->getRemainingAttempts() }} attempt(s) remaining.</p>
                                    </div>
                                    
                                    <div class="action-buttons">
                                        <a href="{{ route('quiz.show', $quiz->id) }}" 
                                           class="btn btn-primary btn-block">
                                            <i class="fas fa-redo"></i> Retake Quiz
                                        </a>
                                    </div>
                                @else
                                    <div class="failed-message">
                                        <i class="fas fa-exclamation-triangle text-warning"></i>
                                        <p>You have used all available attempts for this quiz. Please contact your instructor for assistance.</p>
                                    </div>
                                @endif
                            @endif

                            <div class="action-buttons mt-3">
                                <a href="{{ route('quiz.show', $quiz->id) }}" 
                                   class="btn btn-outline-secondary btn-block">
                                    <i class="fas fa-eye"></i> View Quiz Details
                                </a>
                            </div>
                        </div>

                        <!-- Overall Progress -->
                        @if($progress)
                            <div class="progress-card">
                                <h3>Your Progress</h3>
                                
                                <div class="progress-stats">
                                    <div class="stat-item">
                                        <span class="stat-label">Best Score:</span>
                                        <span class="stat-value">{{ $progress->best_score }}%</span>
                                    </div>
                                    
                                    <div class="stat-item">
                                        <span class="stat-label">Total Attempts:</span>
                                        <span class="stat-value">{{ $progress->attempts_count }}</span>
                                    </div>
                                    
                                    <div class="stat-item">
                                        <span class="stat-label">Status:</span>
                                        <span class="stat-value {{ $progress->is_passed ? 'text-success' : 'text-danger' }}">
                                            {{ $progress->getStatusText() }}
                                        </span>
                                    </div>
                                    
                                    @if($progress->passed_at)
                                        <div class="stat-item">
                                            <span class="stat-label">Passed On:</span>
                                            <span class="stat-value">{{ $progress->passed_at->format('M d, Y') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Share Results -->
                        @if($attempt->is_passed)
                            <div class="share-card">
                                <h3>Share Your Success</h3>
                                <p>Celebrate your achievement!</p>
                                
                                <div class="share-buttons">
                                    <button class="btn btn-social btn-facebook" onclick="shareOnFacebook()">
                                        <i class="fab fa-facebook-f"></i> Facebook
                                    </button>
                                    <button class="btn btn-social btn-twitter" onclick="shareOnTwitter()">
                                        <i class="fab fa-twitter"></i> Twitter
                                    </button>
                                    <button class="btn btn-social btn-linkedin" onclick="shareOnLinkedIn()">
                                        <i class="fab fa-linkedin-in"></i> LinkedIn
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}?v={{ time() }}">
<style>
.quiz-results-page {
    background: #f8fafc;
    min-height: 100vh;
    padding: 2rem 0;
}

.results-header-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.result-status {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.status-icon {
    font-size: 4rem;
}

.result-status.passed .status-icon {
    color: #10b981;
}

.result-status.failed .status-icon {
    color: #ef4444;
}

.status-text h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.result-status.passed .status-text h1 {
    color: #10b981;
}

.result-status.failed .status-text h1 {
    color: #ef4444;
}

.status-text p {
    font-size: 1.125rem;
    color: #6b7280;
    margin: 0;
}

.score-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: conic-gradient(#9144ff 0deg, #9144ff {{ min($attempt->score * 3.6, 360) }}deg, #e5e7eb {{ min($attempt->score * 3.6, 360) }}deg);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
}

.score-circle::before {
    content: '';
    position: absolute;
    width: 90px;
    height: 90px;
    background: white;
    border-radius: 50%;
}

.score-value {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    z-index: 1;
}

.score-label {
    font-size: 0.875rem;
    color: #6b7280;
    z-index: 1;
}

.results-summary-card, .detailed-results-card, .next-steps-card, .progress-card, .share-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(0, 0, 0, 0.02);
    border-radius: 10px;
    border: 1px solid rgba(0, 0, 0, 0.1);
}

.summary-icon {
    font-size: 1.5rem;
    color: #9144ff;
}

.summary-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2d3748;
}

.summary-label {
    font-size: 0.875rem;
    color: #6b7280;
}

.score-progress {
    margin-top: 2rem;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #374151;
}

.progress {
    height: 20px;
    background: #e5e7eb;
    border-radius: 10px;
    position: relative;
    overflow: visible;
}

.progress-bar {
    height: 100%;
    border-radius: 10px;
    transition: width 0.6s ease;
}

.passing-line {
    position: absolute;
    top: -5px;
    bottom: -5px;
    width: 2px;
    background: #f59e0b;
    z-index: 1;
}

.passing-line::after {
    content: 'Pass';
    position: absolute;
    top: -25px;
    left: -15px;
    font-size: 0.75rem;
    color: #f59e0b;
    font-weight: 600;
}

.result-item {
    border-radius: 10px;
    margin-bottom: 1rem;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.1);
}

.result-item.correct {
    border-left: 4px solid #10b981;
    background: rgba(16, 185, 129, 0.05);
}

.result-item.incorrect {
    border-left: 4px solid #ef4444;
    background: rgba(239, 68, 68, 0.05);
}

.result-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.5);
}

.question-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.question-number {
    background: #9144ff;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.875rem;
}

.result-icon {
    font-size: 1.25rem;
}

.points-info {
    font-weight: 700;
    color: #374151;
}

.result-content {
    padding: 1rem;
}

.question-text {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 1rem;
}

.answer-comparison {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.your-answer, .correct-answer {
    padding: 1rem;
    border-radius: 8px;
}

.your-answer {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.correct-answer {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.no-answer {
    color: #6b7280;
    font-style: italic;
}

.success-message, .retry-message, .failed-message {
    text-align: center;
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
}

.success-message {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
    color: #065f46;
}

.retry-message {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
    color: #1e40af;
}

.failed-message {
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid rgba(245, 158, 11, 0.2);
    color: #92400e;
}

.success-message i, .retry-message i, .failed-message i {
    font-size: 2rem;
    margin-bottom: 1rem;
    display: block;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.stat-item:last-child {
    border-bottom: none;
}

.stat-label {
    font-weight: 600;
    color: #4b5563;
}

.stat-value {
    font-weight: 700;
    color: #2d3748;
}

.share-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.btn-social {
    color: white;
    font-weight: 600;
    border: none;
    padding: 0.75rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-facebook { background: #1877f2; }
.btn-twitter { background: #1da1f2; }
.btn-linkedin { background: #0077b5; }

.btn-social:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    color: white;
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

@media (max-width: 768px) {
    .results-header-card {
        flex-direction: column;
        gap: 2rem;
        text-align: center;
    }
    
    .result-status {
        flex-direction: column;
        text-align: center;
    }
    
    .status-text h1 {
        font-size: 2rem;
    }
    
    .summary-grid {
        grid-template-columns: 1fr;
    }
    
    .answer-comparison {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('script')
<script>
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(`I just passed the quiz "${quiz.title}" with a score of {{ $attempt->score }}%!`);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(`I just passed the quiz "${quiz.title}" with a score of {{ $attempt->score }}%! 🎉`);
    window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank', 'width=600,height=400');
}

function shareOnLinkedIn() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
}
</script>
@endpush
