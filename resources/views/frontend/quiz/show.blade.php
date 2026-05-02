@extends('frontend.master')

@section('title', $quiz->title)

@section('content')
<div class="quiz-details-page quiz-page-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Quiz Header -->
                <div class="quiz-glass-card-lg quiz-fade-in">
                    <div class="quiz-header-content">
                        <div class="quiz-status-badge quiz-status-pending">
                            <i class="fas fa-question-circle"></i>
                            Quiz
                        </div>

                        <h1 class="quiz-title">{{ $quiz->title }}</h1>
                        
                        @if($quiz->description)
                            <p class="quiz-description">{{ $quiz->description }}</p>
                        @endif

                        <div class="quiz-meta">
                            <div class="meta-item">
                                <i class="fas fa-book"></i>
                                <span>{{ $quiz->course->title }}</span>
                            </div>
                            
                            @if($quiz->lesson)
                                <div class="meta-item">
                                    <i class="fas fa-play-circle"></i>
                                    <span>Module {{ $quiz->lesson->module_number }} - Day {{ $quiz->lesson->day_number }}</span>
                                </div>
                            @endif
                            
                            <div class="meta-item">
                                <i class="fas fa-question"></i>
                                <span>{{ $quiz->questions()->count() }} Questions</span>
                            </div>
                            
                            @if($quiz->time_limit_minutes)
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ $quiz->time_limit_minutes }} Minutes</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="quiz-main-content">
                    <!-- Quiz Information -->
                    <div class="quiz-content-area">
                        <div class="quiz-info-card quiz-fade-in">
                            <h3>Quiz Information</h3>

                            <div class="quiz-info-stats">
                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $quiz->questions()->count() }}</div>
                                    <div class="quiz-stat-label">Questions</div>
                                </div>

                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $quiz->getTotalPoints() }}</div>
                                    <div class="quiz-stat-label">Points</div>
                                </div>

                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">{{ $quiz->passing_score }}%</div>
                                    <div class="quiz-stat-label">To Pass</div>
                                </div>

                                <div class="quiz-stat-item">
                                    <div class="quiz-stat-value">
                                        {{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes : '∞' }}
                                    </div>
                                    <div class="quiz-stat-label">{{ $quiz->time_limit_minutes ? 'Minutes' : 'No Limit' }}</div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-label">Attempts Allowed</div>
                                    <div class="info-value">{{ $quiz->max_attempts }}</div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-label">Question Order</div>
                                    <div class="info-value">
                                        {{ $quiz->randomize_questions ? 'Randomized' : 'Fixed' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Quiz Instructions -->
                            <div class="quiz-instructions">
                                <div class="quiz-section-header">
                                    <h4 class="quiz-section-title"><i class="fas fa-info-circle"></i> Instructions</h4>
                                </div>
                                <ul class="quiz-instruction-list">
                                    <li>Read each question carefully before selecting your answer</li>
                                    <li>You need to score at least {{ $quiz->passing_score }}% to pass this quiz</li>
                                    <li>You have {{ $quiz->max_attempts }} attempt(s) to complete this quiz</li>
                                    @if($quiz->time_limit_minutes)
                                        <li>You have {{ $quiz->time_limit_minutes }} minutes to complete the quiz</li>
                                        <li>The quiz will be automatically submitted when time expires</li>
                                    @endif
                                    @if($quiz->randomize_questions)
                                        <li>Questions will be presented in random order</li>
                                    @endif
                                    <li>Make sure you have a stable internet connection</li>
                                    <li>Click "Submit Quiz" when you're done with all questions</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Quiz Status & Actions -->
                    <div class="quiz-sidebar">
                        <div class="quiz-progress-section quiz-fade-in">
                            <div class="quiz-progress-header">
                                <h3 class="quiz-progress-title">Your Progress</h3>
                                @if($progress)
                                    <div class="quiz-progress-status {{ $progress->is_passed ? 'completed' : ($progress->is_completed ? 'completed' : 'not-started') }}">
                                        <i class="fas fa-{{ $progress->is_passed ? 'check-circle' : ($progress->is_completed ? 'times-circle' : 'clock') }}"></i>
                                        {{ $progress->getStatusText() }}
                                    </div>
                                @else
                                    <div class="quiz-progress-status not-started">
                                        <i class="fas fa-clock"></i>
                                        Not Started
                                    </div>
                                @endif
                            </div>

                            @if($progress)
                                <div class="quiz-progress-stats">
                                    <div class="quiz-progress-stat">
                                        <div class="quiz-progress-stat-value">{{ $progress->best_score }}%</div>
                                        <div class="quiz-progress-stat-label">Best Score</div>
                                    </div>

                                    <div class="quiz-progress-stat">
                                        <div class="quiz-progress-stat-value">{{ $progress->attempts_count }}/{{ $quiz->max_attempts }}</div>
                                        <div class="quiz-progress-stat-label">Attempts Used</div>
                                    </div>
                                </div>
                                    
                                    @if($progress->attempts_count > 0)
                                        <div class="progress-item">
                                            <span class="label">Last Attempt:</span>
                                            <span class="value">{{ $progress->last_attempt_at->format('M d, Y H:i') }}</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="no-attempts">
                                    <i class="fas fa-clipboard-list fa-3x"></i>
                                    <p>You haven't attempted this quiz yet.</p>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="quiz-actions">
                                @if($inProgressAttempt)
                                    <a href="{{ route('quiz.take', [$quiz->id, $inProgressAttempt->id]) }}"
                                       class="quiz-btn quiz-btn-sm" style="width: 100%;">
                                        <i class="fas fa-play"></i> Continue Quiz
                                    </a>
                                    <small class="text-muted">You have an incomplete attempt</small>
                                @elseif($quiz->canStudentTakeQuiz(auth()->guard('student')->user()))
                                    <form action="{{ route('quiz.start', $quiz->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="quiz-btn quiz-btn-lg" style="width: 100%;">
                                            <i class="fas fa-play"></i>
                                            {{ $progress && $progress->attempts_count > 0 ? 'Retake Quiz' : 'Start Quiz' }}
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-block" disabled>
                                        <i class="fas fa-lock"></i> Quiz Not Available
                                    </button>
                                    <small class="text-muted">
                                        @if($progress && $progress->attempts_count >= $quiz->max_attempts)
                                            Maximum attempts reached
                                        @else
                                            Prerequisites not met
                                        @endif
                                    </small>
                                @endif
                            </div>
                        </div>

                        <!-- Previous Attempts -->
                        @if($attempts->count() > 0)
                            <div class="attempts-card">
                                <h3>Previous Attempts</h3>
                                <div class="attempts-list">
                                    @foreach($attempts->take(5) as $attempt)
                                        <div class="attempt-item">
                                            <div class="attempt-header">
                                                <span class="attempt-number">Attempt #{{ $attempt->attempt_number }}</span>
                                                <span class="attempt-score score-{{ $attempt->is_passed ? 'passed' : 'failed' }}">
                                                    {{ $attempt->score }}%
                                                </span>
                                            </div>
                                            <div class="attempt-details">
                                                <small class="text-muted">
                                                    @if($attempt->completed_at)
                                                        {{ $attempt->completed_at->format('M d, Y H:i') }}
                                                        @if($attempt->time_taken_seconds)
                                                            • {{ $attempt->getFormattedTimeTaken() }}
                                                        @endif
                                                    @else
                                                        In Progress
                                                    @endif
                                                </small>
                                                @if($attempt->completed_at && $quiz->show_results_immediately)
                                                    <a href="{{ route('quiz.result', [$quiz->id, $attempt->id]) }}" 
                                                       class="view-result-link">
                                                        View Results
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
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
.quiz-details-page {
    background: #f8fafc;
    min-height: 100vh;
    padding: 2rem 0;
}

.quiz-header-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.quiz-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #9144ff;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.quiz-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--quiz-text-primary);
    margin-bottom: 1rem;
    line-height: 1.3;
    font-family: 'Poppins', sans-serif;
}

.quiz-description {
    font-size: 1.125rem;
    color: var(--quiz-text-secondary);
    margin-bottom: 1.5rem;
    line-height: 1.6;
    font-family: 'Poppins', sans-serif;
}

.quiz-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    font-weight: 500;
}

.meta-item i {
    color: #9144ff;
}

.quiz-info-card, .quiz-status-card, .attempts-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.info-item {
    text-align: center;
    padding: 1rem;
    background: rgba(145, 68, 255, 0.1);
    border-radius: 10px;
    border: 1px solid rgba(145, 68, 255, 0.2);
}

.info-label {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 0.5rem;
}

.info-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #9144ff;
}

.quiz-instructions {
    background: rgba(59, 130, 246, 0.1);
    border-radius: 10px;
    padding: 1.5rem;
    border-left: 4px solid #3b82f6;
}

.quiz-instructions h4 {
    color: #1e40af;
    margin-bottom: 1rem;
}

.quiz-instructions ul {
    margin: 0;
    padding-left: 1.5rem;
}

.quiz-instructions li {
    margin-bottom: 0.5rem;
    color: #374151;
}

.progress-info {
    margin-bottom: 1.5rem;
}

.progress-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.progress-item:last-child {
    border-bottom: none;
}

.progress-item .label {
    font-weight: 600;
    color: #4b5563;
}

.progress-item .value {
    font-weight: 700;
}

.status-passed { color: #10b981; }
.status-failed { color: #ef4444; }
.status-not-started { color: #6b7280; }

.no-attempts {
    text-align: center;
    padding: 2rem;
    color: #6b7280;
}

.no-attempts i {
    color: #d1d5db;
    margin-bottom: 1rem;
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

.attempts-list {
    max-height: 300px;
    overflow-y: auto;
}

.attempt-item {
    padding: 1rem;
    border-radius: 8px;
    background: rgba(0, 0, 0, 0.02);
    margin-bottom: 0.75rem;
    border: 1px solid rgba(0, 0, 0, 0.1);
}

.attempt-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.attempt-number {
    font-weight: 600;
    color: #374151;
}

.attempt-score {
    font-weight: 700;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
}

.score-passed {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.score-failed {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.attempt-details {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.view-result-link {
    color: #9144ff;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 600;
}

.view-result-link:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .quiz-title {
        font-size: 2rem;
    }
    
    .quiz-meta {
        flex-direction: column;
        gap: 1rem;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush
