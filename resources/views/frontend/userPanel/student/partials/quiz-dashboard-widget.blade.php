{{-- Quiz Dashboard Widget --}}
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}">

<div class="quiz-dashboard-widget">
    <div class="row">
        {{-- Quiz Statistics Overview --}}
        <div class="col-lg-8">
            <div class="quiz-glass-card-lg quiz-fade-in">
                <div class="widget-header">
                    <h4><i class="fas fa-chart-line"></i> Quiz Performance Overview</h4>
                </div>
                
                <div class="quiz-stats-grid">
                    <div class="quiz-stat-item">
                        <div class="quiz-stat-icon quiz-status-pending">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div class="quiz-stat-content">
                            <div class="quiz-stat-number">{{ $quizDashboardData['total_quizzes'] ?? 0 }}</div>
                            <div class="quiz-stat-label">Total Quizzes</div>
                        </div>
                    </div>
                    
                    <div class="quiz-stat-item">
                        <div class="quiz-stat-icon quiz-status-passed">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="quiz-stat-content">
                            <div class="quiz-stat-number">{{ $quizDashboardData['passed_quizzes'] ?? 0 }}</div>
                            <div class="quiz-stat-label">Passed</div>
                        </div>
                    </div>
                    
                    <div class="quiz-stat-item">
                        <div class="quiz-stat-icon quiz-status-failed">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="quiz-stat-content">
                            <div class="quiz-stat-number">{{ $quizDashboardData['failed_quizzes'] ?? 0 }}</div>
                            <div class="quiz-stat-label">Failed</div>
                        </div>
                    </div>
                    
                    <div class="quiz-stat-item">
                        <div class="quiz-stat-icon quiz-status-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="quiz-stat-content">
                            <div class="quiz-stat-number">{{ $quizDashboardData['pending_quizzes'] ?? 0 }}</div>
                            <div class="quiz-stat-label">Pending</div>
                        </div>
                    </div>
                </div>
                
                {{-- Overall Performance --}}
                <div class="quiz-performance-summary">
                    <div class="performance-item">
                        <span class="performance-label">Average Score:</span>
                        <span class="performance-value">{{ $quizDashboardData['average_score'] ?? 0 }}%</span>
                    </div>
                    <div class="performance-item">
                        <span class="performance-label">Total Attempts:</span>
                        <span class="performance-value">{{ $quizDashboardData['total_attempts'] ?? 0 }}</span>
                    </div>
                    <div class="performance-item">
                        <span class="performance-label">Pass Rate:</span>
                        <span class="performance-value">
                            @php
                                $totalQuizzes = $quizDashboardData['total_quizzes'] ?? 0;
                                $passedQuizzes = $quizDashboardData['passed_quizzes'] ?? 0;
                                $passRate = $totalQuizzes > 0 ? round(($passedQuizzes / $totalQuizzes) * 100, 1) : 0;
                            @endphp
                            {{ $passRate }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions & Upcoming Quizzes --}}
        <div class="col-lg-4">
            <div class="quiz-glass-card quiz-slide-in">
                <div class="widget-header">
                    <h5><i class="fas fa-tasks"></i> Upcoming Quizzes</h5>
                </div>
                
                @if(!empty($quizDashboardData['upcoming_quizzes']))
                    <div class="upcoming-quizzes-list">
                        @foreach(array_slice($quizDashboardData['upcoming_quizzes'], 0, 3) as $quiz)
                            <div class="upcoming-quiz-item">
                                <div class="quiz-info">
                                    <h6>{{ $quiz['quiz_title'] }}</h6>
                                    <small class="text-muted">{{ $quiz['course_title'] }}</small>
                                    <div class="quiz-meta">
                                        <span class="quiz-questions">{{ $quiz['questions_count'] }} questions</span>
                                        <span class="quiz-attempts">{{ $quiz['attempts_used'] }}/{{ $quiz['max_attempts'] }} attempts</span>
                                    </div>
                                </div>
                                <div class="quiz-action">
                                    <a href="{{ route('quiz.show', $quiz['quiz_id']) }}" class="quiz-btn quiz-btn-sm">
                                        <i class="fas fa-play"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if(count($quizDashboardData['upcoming_quizzes']) > 3)
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                +{{ count($quizDashboardData['upcoming_quizzes']) - 3 }} more quizzes available
                            </small>
                        </div>
                    @endif
                @else
                    <div class="no-upcoming-quizzes">
                        <div class="empty-state">
                            <i class="fas fa-trophy"></i>
                            <p>Great job! No pending quizzes.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Quiz Attempts --}}
    @if(!empty($quizDashboardData['recent_attempts']))
        <div class="row mt-4">
            <div class="col-12">
                <div class="quiz-glass-card quiz-fade-in">
                    <div class="widget-header">
                        <h5><i class="fas fa-history"></i> Recent Quiz Attempts</h5>
                    </div>
                    
                    <div class="recent-attempts-list">
                        @foreach($quizDashboardData['recent_attempts'] as $attempt)
                            <div class="recent-attempt-item">
                                <div class="attempt-info">
                                    <div class="attempt-title">{{ $attempt['quiz_title'] }}</div>
                                    <div class="attempt-course">{{ $attempt['course_title'] }}</div>
                                    <div class="attempt-date">{{ \Carbon\Carbon::parse($attempt['completed_at'])->diffForHumans() }}</div>
                                </div>
                                <div class="attempt-score">
                                    <div class="score-badge {{ $attempt['is_passed'] ? 'passed' : 'failed' }}">
                                        {{ $attempt['score'] }}%
                                    </div>
                                    <div class="score-status">
                                        @if($attempt['is_passed'])
                                            <i class="fas fa-check-circle text-success"></i> Passed
                                        @else
                                            <i class="fas fa-times-circle text-danger"></i> Failed
                                        @endif
                                    </div>
                                </div>
                                <div class="attempt-action">
                                    <a href="{{ route('quiz.show', $attempt['quiz_id']) }}" class="quiz-btn quiz-btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    {{-- Course Progress with Quiz Integration --}}
    @if(!empty($quizDashboardData['course_progress']))
        <div class="row mt-4">
            <div class="col-12">
                <div class="quiz-glass-card quiz-fade-in">
                    <div class="widget-header">
                        <h5><i class="fas fa-graduation-cap"></i> Course Progress</h5>
                    </div>
                    
                    <div class="course-progress-list">
                        @foreach(array_slice($quizDashboardData['course_progress'], 0, 5) as $courseProgress)
                            <div class="course-progress-item">
                                <div class="course-info">
                                    <h6>{{ $courseProgress['course_title'] }}</h6>
                                    <div class="progress-stats">
                                        <span>Lessons: {{ $courseProgress['completed_lessons'] }}/{{ $courseProgress['total_lessons'] }}</span>
                                        <span>Quizzes: {{ $courseProgress['passed_quizzes'] }}/{{ $courseProgress['total_quizzes'] }}</span>
                                    </div>
                                </div>
                                <div class="course-progress-visual">
                                    <div class="progress-circle" style="--progress: {{ $courseProgress['course_completion_percentage'] }}%;">
                                        <span>{{ $courseProgress['course_completion_percentage'] }}%</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
/* Quiz Dashboard Widget Styles */
.quiz-dashboard-widget {
    margin-bottom: 2rem;
}

.widget-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--quiz-primary-light);
}

.widget-header h4,
.widget-header h5 {
    margin: 0;
    color: var(--quiz-text-primary);
    font-weight: 700;
}

.widget-header i {
    color: var(--quiz-primary);
    margin-right: 8px;
}

/* Quiz Statistics Grid */
.quiz-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.quiz-stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(0, 0, 0, 0.02);
    border-radius: 12px;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.quiz-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.quiz-stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--quiz-text-primary);
    line-height: 1;
}

.quiz-stat-label {
    font-size: 0.875rem;
    color: var(--quiz-text-secondary);
    margin-top: 4px;
}

/* Performance Summary */
.quiz-performance-summary {
    display: flex;
    justify-content: space-around;
    padding: 1rem;
    background: var(--quiz-primary-light);
    border-radius: 12px;
    border: 1px solid rgba(145, 68, 255, 0.2);
}

.performance-item {
    text-align: center;
}

.performance-label {
    display: block;
    font-size: 0.875rem;
    color: var(--quiz-text-secondary);
    margin-bottom: 4px;
}

.performance-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--quiz-primary);
}

/* Upcoming Quizzes */
.upcoming-quizzes-list {
    max-height: 300px;
    overflow-y: auto;
}

.upcoming-quiz-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    margin-bottom: 0.5rem;
    background: rgba(0, 0, 0, 0.02);
    border-radius: 8px;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.upcoming-quiz-item h6 {
    margin: 0 0 4px 0;
    font-size: 0.95rem;
    font-weight: 600;
}

.quiz-meta {
    display: flex;
    gap: 1rem;
    margin-top: 8px;
}

.quiz-meta span {
    font-size: 0.8rem;
    color: var(--quiz-text-muted);
}

.no-upcoming-quizzes .empty-state {
    text-align: center;
    padding: 2rem;
    color: var(--quiz-text-muted);
}

.no-upcoming-quizzes .empty-state i {
    font-size: 2rem;
    color: var(--quiz-primary);
    margin-bottom: 1rem;
}

/* Recent Attempts */
.recent-attempts-list {
    max-height: 400px;
    overflow-y: auto;
}

.recent-attempt-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    margin-bottom: 0.5rem;
    background: rgba(0, 0, 0, 0.02);
    border-radius: 8px;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.attempt-title {
    font-weight: 600;
    color: var(--quiz-text-primary);
}

.attempt-course {
    font-size: 0.875rem;
    color: var(--quiz-text-secondary);
    margin: 4px 0;
}

.attempt-date {
    font-size: 0.8rem;
    color: var(--quiz-text-muted);
}

.score-badge {
    font-size: 1.1rem;
    font-weight: 700;
    padding: 4px 8px;
    border-radius: 6px;
    text-align: center;
}

.score-badge.passed {
    background: var(--quiz-success-light);
    color: var(--quiz-success);
}

.score-badge.failed {
    background: var(--quiz-danger-light);
    color: var(--quiz-danger);
}

.score-status {
    font-size: 0.8rem;
    margin-top: 4px;
    text-align: center;
}

/* Course Progress */
.course-progress-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    margin-bottom: 0.5rem;
    background: rgba(0, 0, 0, 0.02);
    border-radius: 8px;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.course-progress-item h6 {
    margin: 0 0 8px 0;
    font-weight: 600;
}

.progress-stats {
    display: flex;
    gap: 1rem;
    font-size: 0.875rem;
    color: var(--quiz-text-secondary);
}

.progress-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: conic-gradient(var(--quiz-primary) 0deg, var(--quiz-primary) calc(var(--progress) * 3.6deg), #e5e7eb calc(var(--progress) * 3.6deg));
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--quiz-text-primary);
}

.progress-circle::before {
    content: '';
    position: absolute;
    width: 45px;
    height: 45px;
    background: white;
    border-radius: 50%;
}

.progress-circle span {
    position: relative;
    z-index: 1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .quiz-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .quiz-performance-summary {
        flex-direction: column;
        gap: 1rem;
    }
    
    .upcoming-quiz-item,
    .recent-attempt-item,
    .course-progress-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
}
</style>
