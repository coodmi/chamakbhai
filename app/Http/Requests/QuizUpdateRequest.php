<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'nullable|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:1|max:300',
            'max_attempts' => 'required|integer|min:1|max:10',
            'passing_score' => 'required|integer|min:1|max:100',
            'randomize_questions' => 'boolean',
            'show_results_immediately' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'The selected course does not exist.',
            'lesson_id.exists' => 'The selected lesson does not exist.',
            'title.required' => 'Quiz title is required.',
            'title.max' => 'Quiz title cannot exceed 255 characters.',
            'time_limit_minutes.min' => 'Time limit must be at least 1 minute.',
            'time_limit_minutes.max' => 'Time limit cannot exceed 300 minutes (5 hours).',
            'max_attempts.required' => 'Maximum attempts is required.',
            'max_attempts.min' => 'Maximum attempts must be at least 1.',
            'max_attempts.max' => 'Maximum attempts cannot exceed 10.',
            'passing_score.required' => 'Passing score is required.',
            'passing_score.min' => 'Passing score must be at least 1%.',
            'passing_score.max' => 'Passing score cannot exceed 100%.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Convert checkbox values to boolean
        // Handle both hidden input approach and direct checkbox approach
        $this->merge([
            'randomize_questions' => $this->input('randomize_questions') == '1' || $this->input('randomize_questions') === true,
            'show_results_immediately' => $this->input('show_results_immediately') == '1' || $this->input('show_results_immediately') === true,
            'is_active' => $this->input('is_active') == '1' || $this->input('is_active') === true,
        ]);

        // Set lesson_id to null if empty
        if ($this->lesson_id === '') {
            $this->merge(['lesson_id' => null]);
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate that lesson belongs to the selected course
            if ($this->lesson_id && $this->course_id) {
                $lesson = \App\Models\Lesson::find($this->lesson_id);
                if ($lesson && $lesson->course_id != $this->course_id) {
                    $validator->errors()->add('lesson_id', 'The selected lesson does not belong to the selected course.');
                }
            }

            // Check if quiz has attempts before allowing certain changes
            $quiz = $this->route('quiz');
            if ($quiz && $quiz->attempts()->count() > 0) {
                // Don't allow changing course or lesson if quiz has attempts
                if ($this->course_id != $quiz->course_id) {
                    $validator->errors()->add('course_id', 'Cannot change course for a quiz that has student attempts.');
                }
                
                if ($this->lesson_id != $quiz->lesson_id) {
                    $validator->errors()->add('lesson_id', 'Cannot change lesson for a quiz that has student attempts.');
                }
            }
        });
    }
}
