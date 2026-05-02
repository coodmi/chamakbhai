<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use App\Models\Course;
use App\Models\Lesson;
use App\Http\Requests\QuizStoreRequest;
use App\Http\Requests\QuizUpdateRequest;
use App\Services\QuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class QuizController extends Controller
{
    protected $quizService;

    public function __construct(QuizService $quizService)
    {
        $this->middleware('auth');
        $this->quizService = $quizService;
    }

    /**
     * Display a listing of quizzes.
     */
    public function index(Request $request)
    {
        $query = Quiz::with(['course', 'lesson.topics']);

        // Filter by course if provided
        if ($request->has('course_id') && $request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by status if provided
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $quizzes = $query->orderBy('created_at', 'desc')->paginate(15);
        $courses = Course::where('is_active', 1)->get();

        return view('backend.pages.quiz.index', compact('quizzes', 'courses'));
    }

    /**
     * Show the form for creating a new quiz.
     */
    public function create()
    {
        $courses = Course::where('is_active', 1)->get();
        return view('backend.pages.quiz.create', compact('courses'));
    }

    /**
     * Store a newly created quiz in storage.
     */
    public function store(QuizStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            // Log the validated data for debugging
            \Log::info('Quiz creation data:', $request->validated());

            $quiz = $this->quizService->store($request->validated());

            DB::commit();

            \Log::info('Quiz created successfully:', ['quiz_id' => $quiz->id]);

            return redirect()->route('admin.quiz.show', $quiz->id)
                           ->with('success', 'Quiz created successfully!');
        } catch (Exception $e) {
            DB::rollBack();

            \Log::error('Quiz creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Error creating quiz: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified quiz.
     */
    public function show(Quiz $quiz)
    {
        $quiz->load(['course', 'lesson.topics', 'questions.answers']);
        $statistics = $quiz->getStatistics();

        return view('backend.pages.quiz.show', compact('quiz', 'statistics'));
    }

    /**
     * Show the form for editing the specified quiz.
     */
    public function edit(Quiz $quiz)
    {
        $quiz->load(['course', 'lesson', 'questions.answers']);
        $courses = Course::where('is_active', 1)->get();
        
        // Get lessons for the selected course
        $lessons = [];
        if ($quiz->course_id) {
            $lessons = Lesson::with('topics')
                           ->where('course_id', $quiz->course_id)
                           ->where('is_active', 1)
                           ->orderBy('module_number')
                           ->orderBy('day_number')
                           ->get();
        }
        
        return view('backend.pages.quiz.edit', compact('quiz', 'courses', 'lessons'));
    }

    /**
     * Update the specified quiz in storage.
     */
    public function update(QuizUpdateRequest $request, Quiz $quiz)
    {
        try {
            DB::beginTransaction();
            
            $this->quizService->update($quiz, $request->validated());
            
            DB::commit();
            
            return redirect()->route('admin.quiz.show', $quiz->id)
                           ->with('success', 'Quiz updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Error updating quiz: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified quiz from storage.
     */
    public function destroy(Quiz $quiz)
    {
        try {
            $this->quizService->destroy($quiz);
            
            return redirect()->route('admin.quiz.index')
                           ->with('success', 'Quiz deleted successfully!');
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error deleting quiz: ' . $e->getMessage());
        }
    }

    /**
     * Toggle quiz active status.
     */
    public function toggleStatus(Quiz $quiz)
    {
        try {
            $quiz->is_active = !$quiz->is_active;
            $quiz->save();
            
            $status = $quiz->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                           ->with('success', "Quiz {$status} successfully!");
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error updating quiz status: ' . $e->getMessage());
        }
    }

    /**
     * Get lessons for a course (AJAX endpoint).
     */
    public function getLessonsForCourse(Request $request)
    {
        $courseId = $request->get('course_id');
        
        if (!$courseId) {
            return response()->json([]);
        }
        
        $lessons = Lesson::with('topics')
                        ->where('course_id', $courseId)
                        ->where('is_active', 1)
                        ->orderBy('module_number')
                        ->orderBy('day_number')
                        ->get()
                        ->map(function ($lesson) {
                            // Get the first topic name as the lesson title (matching admin lessons table)
                            $lessonTitle = $lesson->topics->first()?->topic_name ??
                                          $lesson->title ??
                                          Str::limit($lesson->short_description, 60);

                            return [
                                'id' => $lesson->id,
                                'title' => $lessonTitle,
                                'module_number' => $lesson->module_number,
                                'day_number' => $lesson->day_number,
                            ];
                        });
        
        return response()->json([
            'success' => true,
            'lessons' => $lessons
        ]);
    }

    /**
     * Manage quiz questions.
     */
    public function manageQuestions(Quiz $quiz)
    {
        $quiz->load(['questions.answers']);
        return view('backend.pages.quiz.questions', compact('quiz'));
    }

    /**
     * Store a new question for the quiz.
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validationRules = [
            'question' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false',
            'points' => 'required|integer|min:1',
        ];

        // Add conditional validation based on question type
        if ($request->type === 'true_false') {
            $validationRules['correct_tf'] = 'required|in:true,false';
        } else {
            $validationRules['answers'] = 'required|array|min:2';
            $validationRules['answers.*'] = 'required|string|min:1';
            $validationRules['correct_answers'] = 'required|array|min:1';
        }

        $request->validate($validationRules);

        // Additional validation for answers array
        if ($request->type !== 'true_false' && $request->answers) {
            $nonEmptyAnswers = array_filter($request->answers, function($answer) {
                return !empty(trim($answer));
            });

            if (count($nonEmptyAnswers) < 2) {
                return redirect()->back()
                               ->withInput()
                               ->with('error', 'Please provide at least 2 non-empty answer options.');
            }
        }

        try {
            DB::beginTransaction();

            \Log::info('Creating question:', [
                'quiz_id' => $quiz->id,
                'question' => $request->question,
                'type' => $request->type,
                'points' => $request->points,
                'answers' => $request->answers,
                'correct_answers' => $request->correct_answers,
                'all_request_data' => $request->all()
            ]);

            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => $request->question,
                'type' => $request->type,
                'points' => $request->points,
                'sort_order' => $quiz->questions()->count() + 1,
            ]);

            // Handle answer creation based on question type
            if ($request->type === 'true_false') {
                // For True/False questions, create answers based on correct_tf selection
                $correctAnswer = $request->correct_tf === 'true' ? 'True' : 'False';

                QuizAnswer::create([
                    'question_id' => $question->id,
                    'answer' => 'True',
                    'is_correct' => $correctAnswer === 'True',
                    'sort_order' => 1,
                ]);

                QuizAnswer::create([
                    'question_id' => $question->id,
                    'answer' => 'False',
                    'is_correct' => $correctAnswer === 'False',
                    'sort_order' => 2,
                ]);

                \Log::info('Created True/False answers:', [
                    'question_id' => $question->id,
                    'correct_answer' => $correctAnswer
                ]);
            } else {
                // For Multiple Choice questions, process answers array
                $createdAnswers = 0;
                if ($request->answers && is_array($request->answers)) {
                    foreach ($request->answers as $index => $answerText) {
                        // Skip empty or null answers
                        if (empty(trim($answerText))) {
                            \Log::warning('Skipping empty answer at index: ' . $index, [
                                'question_id' => $question->id,
                                'answer_text' => $answerText
                            ]);
                            continue;
                        }

                        QuizAnswer::create([
                            'question_id' => $question->id,
                            'answer' => trim($answerText),
                            'is_correct' => in_array($index, $request->correct_answers ?? []),
                            'sort_order' => $index + 1,
                        ]);
                        $createdAnswers++;
                    }
                }

                // Ensure we have at least 2 answers for multiple choice
                if ($createdAnswers < 2) {
                    throw new Exception('Question must have at least 2 valid answers. Only ' . $createdAnswers . ' valid answers were provided.');
                }
            }

            DB::commit();

            \Log::info('Question created successfully:', ['question_id' => $question->id]);

            return redirect()->back()
                           ->with('success', 'Question added successfully!');
        } catch (Exception $e) {
            DB::rollBack();

            \Log::error('Question creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return redirect()->back()
                           ->with('error', 'Error adding question: ' . $e->getMessage());
        }
    }

    /**
     * Get question data for editing (AJAX endpoint).
     */
    public function getQuestionForEdit(Quiz $quiz, $questionId)
    {
        try {
            \Log::info('Loading question for edit:', [
                'quiz_id' => $quiz->id,
                'question_id' => $questionId
            ]);

            // Find the question manually to better handle errors
            $question = QuizQuestion::where('id', $questionId)
                                   ->where('quiz_id', $quiz->id)
                                   ->first();

            if (!$question) {
                \Log::error('Question not found:', [
                    'quiz_id' => $quiz->id,
                    'question_id' => $questionId
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Question not found'
                ], 404);
            }

            \Log::info('Question found:', [
                'question_id' => $question->id,
                'question_text' => $question->question,
                'question_type' => $question->type
            ]);

            $question->load('answers');

            \Log::info('Question loaded with answers:', [
                'question_id' => $question->id,
                'answers_count' => $question->answers->count()
            ]);

            $html = view('backend.pages.quiz.partials.edit-question-form', compact('question'))->render();

            \Log::info('HTML rendered successfully for question:', ['question_id' => $question->id]);

            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        } catch (Exception $e) {
            \Log::error('Error loading question for edit:', [
                'quiz_id' => $quiz->id ?? 'unknown',
                'question_id' => $questionId ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error loading question data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a question.
     */
    public function updateQuestion(Request $request, Quiz $quiz, QuizQuestion $question)
    {
        $validationRules = [
            'question' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false',
            'points' => 'required|integer|min:1',
        ];

        // Add conditional validation based on question type
        if ($request->type === 'true_false') {
            $validationRules['correct_tf'] = 'required|in:true,false';
        } else {
            $validationRules['answers'] = 'required|array|min:2';
            $validationRules['answers.*'] = 'required|string';
            $validationRules['correct_answers'] = 'required|array|min:1';
        }

        $request->validate($validationRules);

        try {
            DB::beginTransaction();
            
            $question->update([
                'question' => $request->question,
                'type' => $request->type,
                'points' => $request->points,
            ]);

            // Delete existing answers
            $question->answers()->delete();

            // Create new answers based on question type
            if ($request->type === 'true_false') {
                // For True/False questions, create answers based on correct_tf selection
                $correctAnswer = $request->correct_tf === 'true' ? 'True' : 'False';

                QuizAnswer::create([
                    'question_id' => $question->id,
                    'answer' => 'True',
                    'is_correct' => $correctAnswer === 'True',
                    'sort_order' => 1,
                ]);

                QuizAnswer::create([
                    'question_id' => $question->id,
                    'answer' => 'False',
                    'is_correct' => $correctAnswer === 'False',
                    'sort_order' => 2,
                ]);

                \Log::info('Updated True/False answers:', [
                    'question_id' => $question->id,
                    'correct_answer' => $correctAnswer
                ]);
            } else {
                // For Multiple Choice questions, process answers array
                if ($request->answers && is_array($request->answers)) {
                    foreach ($request->answers as $index => $answerText) {
                        QuizAnswer::create([
                            'question_id' => $question->id,
                            'answer' => $answerText,
                            'is_correct' => in_array($index, $request->correct_answers ?? []),
                            'sort_order' => $index + 1,
                        ]);
                    }
                }
            }
            
            DB::commit();
            
            return redirect()->back()
                           ->with('success', 'Question updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->with('error', 'Error updating question: ' . $e->getMessage());
        }
    }

    /**
     * Delete a question.
     */
    public function deleteQuestion(Quiz $quiz, QuizQuestion $question)
    {
        try {
            $question->delete();
            
            return redirect()->back()
                           ->with('success', 'Question deleted successfully!');
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error deleting question: ' . $e->getMessage());
        }
    }
}
