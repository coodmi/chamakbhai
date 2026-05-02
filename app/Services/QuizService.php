<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use Illuminate\Support\Facades\DB;

class QuizService
{
    /**
     * Store a new quiz.
     */
    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            $quiz = Quiz::create([
                'course_id' => $data['course_id'],
                'lesson_id' => $data['lesson_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'time_limit_minutes' => $data['time_limit_minutes'] ?? null,
                'max_attempts' => $data['max_attempts'] ?? 3,
                'passing_score' => $data['passing_score'] ?? 70,
                'randomize_questions' => $data['randomize_questions'] ?? false,
                'show_results_immediately' => $data['show_results_immediately'] ?? true,
                'is_active' => $data['is_active'] ?? true,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            // If questions are provided, create them
            if (isset($data['questions']) && is_array($data['questions'])) {
                $this->createQuestions($quiz, $data['questions']);
            }

            return $quiz;
        });
    }

    /**
     * Update an existing quiz.
     */
    public function update(Quiz $quiz, array $data)
    {
        return DB::transaction(function () use ($quiz, $data) {
            $quiz->update([
                'course_id' => $data['course_id'],
                'lesson_id' => $data['lesson_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'time_limit_minutes' => $data['time_limit_minutes'] ?? null,
                'max_attempts' => $data['max_attempts'] ?? 3,
                'passing_score' => $data['passing_score'] ?? 70,
                'randomize_questions' => $data['randomize_questions'] ?? false,
                'show_results_immediately' => $data['show_results_immediately'] ?? true,
                'is_active' => $data['is_active'] ?? true,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            // If questions are provided, update them
            if (isset($data['questions']) && is_array($data['questions'])) {
                // Delete existing questions and create new ones
                $quiz->questions()->delete();
                $this->createQuestions($quiz, $data['questions']);
            }

            return $quiz;
        });
    }

    /**
     * Delete a quiz.
     */
    public function destroy(Quiz $quiz)
    {
        return DB::transaction(function () use ($quiz) {
            // Delete all related data (cascade should handle this, but being explicit)
            $quiz->questions()->delete();
            $quiz->attempts()->delete();
            $quiz->progress()->delete();
            
            return $quiz->delete();
        });
    }

    /**
     * Create questions for a quiz.
     */
    protected function createQuestions(Quiz $quiz, array $questionsData)
    {
        foreach ($questionsData as $index => $questionData) {
            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => $questionData['question'],
                'type' => $questionData['type'] ?? 'multiple_choice',
                'points' => $questionData['points'] ?? 1,
                'sort_order' => $index + 1,
                'is_active' => $questionData['is_active'] ?? true,
            ]);

            // Create answers for the question
            if (isset($questionData['answers']) && is_array($questionData['answers'])) {
                $this->createAnswers($question, $questionData['answers']);
            }
        }
    }

    /**
     * Create answers for a question.
     */
    protected function createAnswers(QuizQuestion $question, array $answersData)
    {
        foreach ($answersData as $index => $answerData) {
            QuizAnswer::create([
                'question_id' => $question->id,
                'answer' => $answerData['answer'],
                'is_correct' => $answerData['is_correct'] ?? false,
                'sort_order' => $index + 1,
            ]);
        }
    }

    /**
     * Duplicate a quiz.
     */
    public function duplicate(Quiz $originalQuiz, array $overrides = [])
    {
        return DB::transaction(function () use ($originalQuiz, $overrides) {
            // Create new quiz with same data
            $newQuizData = $originalQuiz->toArray();
            unset($newQuizData['id'], $newQuizData['created_at'], $newQuizData['updated_at']);
            
            // Apply overrides
            $newQuizData = array_merge($newQuizData, $overrides);
            $newQuizData['title'] = $newQuizData['title'] . ' (Copy)';
            
            $newQuiz = Quiz::create($newQuizData);

            // Duplicate questions and answers
            foreach ($originalQuiz->questions as $originalQuestion) {
                $newQuestion = QuizQuestion::create([
                    'quiz_id' => $newQuiz->id,
                    'question' => $originalQuestion->question,
                    'type' => $originalQuestion->type,
                    'points' => $originalQuestion->points,
                    'sort_order' => $originalQuestion->sort_order,
                    'is_active' => $originalQuestion->is_active,
                ]);

                // Duplicate answers
                foreach ($originalQuestion->answers as $originalAnswer) {
                    QuizAnswer::create([
                        'question_id' => $newQuestion->id,
                        'answer' => $originalAnswer->answer,
                        'is_correct' => $originalAnswer->is_correct,
                        'sort_order' => $originalAnswer->sort_order,
                    ]);
                }
            }

            return $newQuiz;
        });
    }

    /**
     * Reorder quiz questions.
     */
    public function reorderQuestions(Quiz $quiz, array $questionIds)
    {
        return DB::transaction(function () use ($quiz, $questionIds) {
            foreach ($questionIds as $index => $questionId) {
                QuizQuestion::where('id', $questionId)
                           ->where('quiz_id', $quiz->id)
                           ->update(['sort_order' => $index + 1]);
            }
        });
    }

    /**
     * Get quiz analytics.
     */
    public function getAnalytics(Quiz $quiz)
    {
        $totalAttempts = $quiz->attempts()->count();
        $completedAttempts = $quiz->attempts()->completed()->count();
        $passedAttempts = $quiz->attempts()->passed()->count();
        $failedAttempts = $quiz->attempts()->failed()->count();
        
        $averageScore = $quiz->attempts()->completed()->avg('score') ?? 0;
        $averageTime = $quiz->attempts()->completed()->avg('time_taken_seconds') ?? 0;
        
        $passRate = $completedAttempts > 0 ? ($passedAttempts / $completedAttempts) * 100 : 0;
        
        return [
            'total_attempts' => $totalAttempts,
            'completed_attempts' => $completedAttempts,
            'passed_attempts' => $passedAttempts,
            'failed_attempts' => $failedAttempts,
            'pass_rate' => round($passRate, 2),
            'average_score' => round($averageScore, 2),
            'average_time_minutes' => round($averageTime / 60, 2),
            'total_questions' => $quiz->questions()->count(),
            'total_points' => $quiz->getTotalPoints(),
        ];
    }

    /**
     * Get student performance for a quiz.
     */
    public function getStudentPerformance(Quiz $quiz, $limit = 10)
    {
        return $quiz->attempts()
                   ->with('student')
                   ->completed()
                   ->orderBy('score', 'desc')
                   ->limit($limit)
                   ->get()
                   ->map(function ($attempt) {
                       return [
                           'student_name' => $attempt->student->name,
                           'student_email' => $attempt->student->email,
                           'score' => $attempt->score,
                           'is_passed' => $attempt->is_passed,
                           'completed_at' => $attempt->completed_at,
                           'time_taken' => $attempt->getFormattedTimeTaken(),
                       ];
                   });
    }

    /**
     * Export quiz results to CSV.
     */
    public function exportResults(Quiz $quiz)
    {
        $attempts = $quiz->attempts()
                        ->with('student')
                        ->completed()
                        ->orderBy('completed_at', 'desc')
                        ->get();

        $csvData = [];
        $csvData[] = [
            'Student Name',
            'Student Email',
            'Attempt Number',
            'Score (%)',
            'Status',
            'Completed At',
            'Time Taken',
            'Total Questions',
            'Correct Answers'
        ];

        foreach ($attempts as $attempt) {
            $csvData[] = [
                $attempt->student->name,
                $attempt->student->email,
                $attempt->attempt_number,
                $attempt->score,
                $attempt->is_passed ? 'Passed' : 'Failed',
                $attempt->completed_at->format('Y-m-d H:i:s'),
                $attempt->getFormattedTimeTaken(),
                $attempt->total_questions,
                $attempt->correct_answers,
            ];
        }

        return $csvData;
    }
}
