@extends('backend.master')

@section('title', 'Manage Questions: ' . $quiz->title)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/quiz-system.css') }}">
<style>
.answer-sections {
    margin-top: 15px;
}
.answer-option {
    margin-bottom: 12px;
}

/* Clean admin panel styling for add question form */
#addQuestionSection .card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

#addQuestionSection .form-group h6 {
    color: #495057;
    font-weight: 600;
}

#addQuestionSection .alert-info {
    background-color: rgba(23, 162, 184, 0.1);
    border-color: rgba(23, 162, 184, 0.2);
    color: #0c5460;
}

/* Modal Enhancements */
.modal-content {
    border: none;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-bottom: 1px solid rgba(145, 68, 255, 0.2);
    background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
    border-radius: 16px 16px 0 0;
}

.modal-title {
    color: #9144ff;
    font-weight: 600;
}

.modal-footer {
    border-top: 1px solid rgba(145, 68, 255, 0.2);
    background: rgba(145, 68, 255, 0.02);
    border-radius: 0 0 16px 16px;
}

.form-control:focus {
    border-color: #9144ff;
    box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
}

.form-check-input:checked {
    background-color: #9144ff;
    border-color: #9144ff;
}

.input-group-text {
    background-color: rgba(145, 68, 255, 0.1);
    border-color: rgba(145, 68, 255, 0.2);
    color: #9144ff;
}

.required::after {
    content: " *";
    color: #ef4444;
}

/* Question Cards */
.card {
    border: 1px solid rgba(145, 68, 255, 0.1);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.card-header {
    background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
    border-bottom: 1px solid rgba(145, 68, 255, 0.2);
    border-radius: 12px 12px 0 0;
}

.answer-item {
    padding: 8px 12px;
    border-radius: 8px;
    background: rgba(145, 68, 255, 0.05);
    border: 1px solid rgba(145, 68, 255, 0.1);
    transition: all 0.2s ease;
}

.answer-item:hover {
    background: rgba(145, 68, 255, 0.1);
}

/* Badge Styling */
.badge-primary {
    background: linear-gradient(135deg, #9144ff, #7c3aed) !important;
    border: none;
    box-shadow: 0 2px 8px rgba(145, 68, 255, 0.3);
}
</style>
@endsection

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Manage Questions: {{ $quiz->title }}</h4>
            <div>
                <div class="dropdown d-inline-block">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="addQuestionDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-plus"></i> Add Question
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="addQuestionDropdown">
                        <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('multiple_choice'); return false;">
                            <i class="fas fa-list-ul mr-2 text-primary"></i>Multiple Choice Question
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('true_false'); return false;">
                            <i class="fas fa-check-circle mr-2 text-success"></i>True/False Question
                        </a>
                    </div>
                </div>
                <a href="{{ route('admin.quiz.show', $quiz->id) }}" class="btn btn-info ml-2">
                    <i class="fas fa-eye"></i> View Quiz
                </a>
                <a href="{{ route('admin.quiz.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left"></i> Back to Quizzes
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Add Question Form Section -->
            <div id="addQuestionSection" class="mb-4" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-plus-circle mr-2"></i>
                                <span id="addQuestionTitle">Add New Question</span>
                            </h5>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="hideAddQuestionForm()">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.quiz.questions.store', $quiz->id) }}" method="POST" id="inlineAddQuestionForm">
                            @csrf
                            <input type="hidden" name="type" id="selectedQuestionType">

                            <div class="form-group">
                                <label for="inline_question">Question <span class="text-danger">*</span></label>
                                <textarea name="question" id="inline_question" rows="3"
                                          class="form-control @error('question') is-invalid @enderror"
                                          required placeholder="Enter your question here...">{{ old('question') }}</textarea>
                                @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inline_points">Points <span class="text-danger">*</span></label>
                                        <input type="number" name="points" id="inline_points"
                                               class="form-control @error('points') is-invalid @enderror"
                                               value="{{ old('points', 1) }}" min="1" required>
                                        @error('points')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Question Type <span class="text-danger">*</span></label>
                                        <div class="form-control-plaintext">
                                            <span id="questionTypeDisplay" class="badge badge-primary">
                                                <i class="fas fa-question-circle mr-1"></i>
                                                <span id="questionTypeText">Question Type</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Multiple Choice Form -->
                            <div id="inline-multiple-choice-form" style="display: none;">
                                <div class="form-group">
                                    <h6 class="mb-3">
                                        <i class="fas fa-list-ul mr-2"></i>Multiple Choice Options
                                    </h6>
                                    <div id="inline-mc-answers">
                                        <div class="answer-option mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <input type="checkbox" name="correct_answers[]" value="0" title="Mark as correct answer">
                                                    </div>
                                                </div>
                                                <input type="text" name="answers[]" class="form-control" placeholder="Answer option 1" maxlength="255" required>
                                            </div>
                                        </div>
                                        <div class="answer-option mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <input type="checkbox" name="correct_answers[]" value="1" title="Mark as correct answer">
                                                    </div>
                                                </div>
                                                <input type="text" name="answers[]" class="form-control" placeholder="Answer option 2" maxlength="255" required>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addInlineAnswerOption()">
                                        <i class="fas fa-plus"></i> Add Option
                                    </button>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Check the boxes next to correct answers. You can select multiple correct answers.
                                    </div>
                                </div>
                            </div>

                            <!-- True/False Form -->
                            <div id="inline-true-false-form" style="display: none;">
                                <div class="form-group">
                                    <h6 class="mb-3">
                                        <i class="fas fa-check-circle mr-2"></i>True/False Options
                                    </h6>
                                    <div class="form-group">
                                        <label>Select the Correct Answer <span class="text-danger">*</span></label>
                                        <div class="form-check form-check-inline mr-4">
                                            <input class="form-check-input" type="radio" name="correct_tf" value="true" id="inline_true_option">
                                            <label class="form-check-label" for="inline_true_option">
                                                <i class="fas fa-check text-success mr-1"></i>True
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="correct_tf" value="false" id="inline_false_option">
                                            <label class="form-check-label" for="inline_false_option">
                                                <i class="fas fa-times text-danger mr-1"></i>False
                                            </label>
                                        </div>
                                    </div>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Select whether the statement is true or false.
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus"></i> Add Question
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary ml-2" onclick="hideAddQuestionForm()">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @if($quiz->questions->count() > 0)
                <div class="questions-list">
                    @foreach($quiz->questions as $index => $question)
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Question {{ $index + 1 }}</h6>
                                    <small class="text-muted">
                                        Type: {{ ucfirst(str_replace('_', ' ', $question->type)) }} |
                                        Points: {{ $question->points }}
                                    </small>
                                </div>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-warning"
                                            onclick="editQuestion({{ $question->id }})" title="Edit Question">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="deleteQuestion({{ $question->id }})" title="Delete Question">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="question-text mb-3">
                                    <strong>{{ $question->question }}</strong>
                                </div>
                                <div class="answers-list">
                                    <h6 class="mb-3" style="color: #9144ff;">
                                        <i class="fas fa-list-ul mr-2"></i>Answers:
                                    </h6>
                                    @foreach($question->answers as $answer)
                                        <div class="answer-item d-flex align-items-center mb-2">
                                            @if($answer->is_correct)
                                                <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                                            @else
                                                <i class="fas fa-circle text-muted mr-2"></i>
                                            @endif
                                            <span class="{{ $answer->is_correct ? 'font-weight-bold' : '' }}"
                                                  style="{{ $answer->is_correct ? 'color: #10b981;' : '' }}">
                                                {{ $answer->answer }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="quiz-glass-card p-5">
                        <i class="fas fa-question-circle fa-4x mb-4" style="color: #9144ff; opacity: 0.6;"></i>
                        <h5 style="color: #9144ff;">No questions added yet</h5>
                        <p class="text-muted mb-4">Select a question type from the "Add Question" dropdown above to create your first question.</p>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                <i class="fas fa-plus"></i> Add Your First Question
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('multiple_choice'); return false;">
                                    <i class="fas fa-list-ul mr-2 text-primary"></i>Multiple Choice Question
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('true_false'); return false;">
                                    <i class="fas fa-check-circle mr-2 text-success"></i>True/False Question
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>



<!-- Delete Question Modal -->
<div class="modal fade" id="deleteQuestionModal" tabindex="-1" role="dialog" aria-labelledby="deleteQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteQuestionModalLabel">Delete Question</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this question? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="quiz-btn quiz-btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteQuestionForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="quiz-btn quiz-btn-danger">
                        <i class="fas fa-trash"></i> Delete Question
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
// Quiz Question Management Script - Immediate Global scope
console.log('Quiz script loading...');

// Global variables
var inlineAnswerOptionCount = 2;

/**
 * Show the add question form for the selected type
 */
window.showAddQuestionForm = function(questionType) {
        try {
            console.log('showAddQuestionForm called with type:', questionType);

            const addSection = document.getElementById('addQuestionSection');
            const titleElement = document.getElementById('addQuestionTitle');
            const typeInput = document.getElementById('selectedQuestionType');
            const typeDisplay = document.getElementById('questionTypeText');
            const mcForm = document.getElementById('inline-multiple-choice-form');
            const tfForm = document.getElementById('inline-true-false-form');

            if (!addSection || !titleElement || !typeInput || !typeDisplay || !mcForm || !tfForm) {
                console.error('Required elements not found for showAddQuestionForm');
                return;
            }

            // Reset form
            document.getElementById('inlineAddQuestionForm').reset();

            // Set question type
            typeInput.value = questionType;

            // Update display
            if (questionType === 'multiple_choice') {
                titleElement.textContent = 'Add Multiple Choice Question';
                typeDisplay.textContent = 'Multiple Choice';
                mcForm.style.display = 'block';
                tfForm.style.display = 'none';

                // Set required attributes for multiple choice
                const answerInputs = mcForm.querySelectorAll('input[name="answers[]"]');
                answerInputs.forEach(input => input.required = true);

                // Clear true/false required
                const tfInputs = tfForm.querySelectorAll('input[type="radio"]');
                tfInputs.forEach(input => input.required = false);

            } else if (questionType === 'true_false') {
                titleElement.textContent = 'Add True/False Question';
                typeDisplay.textContent = 'True/False';
                mcForm.style.display = 'none';
                tfForm.style.display = 'block';

                // Set required attributes for true/false
                const tfInputs = tfForm.querySelectorAll('input[type="radio"]');
                tfInputs.forEach(input => input.required = true);

                // Clear multiple choice required
                const answerInputs = mcForm.querySelectorAll('input[name="answers[]"]');
                answerInputs.forEach(input => input.required = false);
            }

            // Show the form section
            addSection.style.display = 'block';

            // Scroll to form
            addSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

            // Focus on question textarea
            setTimeout(() => {
                document.getElementById('inline_question').focus();
            }, 300);

            console.log('Add question form shown for type:', questionType);

    } catch (error) {
        console.error('Error in showAddQuestionForm:', error);
    }
};

/**
 * Hide the add question form
 */
window.hideAddQuestionForm = function() {
        try {
            const addSection = document.getElementById('addQuestionSection');
            if (addSection) {
                addSection.style.display = 'none';

                // Reset form
                document.getElementById('inlineAddQuestionForm').reset();

                // Reset answer options count
                inlineAnswerOptionCount = 2;

                // Remove extra answer options
                const mcAnswers = document.getElementById('inline-mc-answers');
                if (mcAnswers) {
                    const answerOptions = mcAnswers.querySelectorAll('.answer-option');
                    // Keep only first 2 options
                    for (let i = 2; i < answerOptions.length; i++) {
                        answerOptions[i].remove();
                    }
                }
            }
            console.log('Add question form hidden');
    } catch (error) {
        console.error('Error in hideAddQuestionForm:', error);
    }
};

/**
 * Add new answer option for inline multiple choice questions
 */
window.addInlineAnswerOption = function() {
        try {
            const container = document.getElementById('inline-mc-answers');
            if (!container) return;

            const newOption = document.createElement('div');
            newOption.className = 'answer-option mb-3';
            newOption.innerHTML = `
                <div class="input-group">
                    <div class="input-group-prepend">
                        <div class="input-group-text">
                            <input type="checkbox" name="correct_answers[]" value="${inlineAnswerOptionCount}" title="Mark as correct answer">
                        </div>
                    </div>
                    <input type="text" name="answers[]" class="form-control" placeholder="Answer option ${inlineAnswerOptionCount + 1}" required maxlength="255">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeInlineAnswerOption(this)" title="Remove this option">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(newOption);
            inlineAnswerOptionCount++;

            console.log('Added inline answer option, count now:', inlineAnswerOptionCount);
    } catch (error) {
        console.error('Error in addInlineAnswerOption:', error);
    }
};

/**
 * Remove inline answer option for multiple choice questions
 */
window.removeInlineAnswerOption = function(button) {
        try {
            const answerOptions = document.querySelectorAll('#inline-mc-answers .answer-option');

            if (answerOptions.length <= 2) {
                alert('You must have at least 2 answer options.');
                return;
            }

            const optionToRemove = button.closest('.answer-option');
            if (optionToRemove) {
                optionToRemove.remove();
                console.log('Removed inline answer option');
            }
    } catch (error) {
        console.error('Error in removeInlineAnswerOption:', error);
    }
};

/**
 * Validate inline form before submission
 */
window.validateInlineQuestionForm = function(form) {
        try {
            const type = document.getElementById('selectedQuestionType').value;
            const question = document.getElementById('inline_question').value.trim();
            const points = document.getElementById('inline_points').value;

            if (!question) {
                alert('Please enter a question.');
                document.getElementById('inline_question').focus();
                return false;
            }

            if (!type) {
                alert('Please select a question type.');
                return false;
            }

            if (!points || points < 1) {
                alert('Please enter valid points (minimum 1).');
                document.getElementById('inline_points').focus();
                return false;
            }

            if (type === 'true_false') {
                const correctTF = document.querySelector('input[name="correct_tf"]:checked');
                if (!correctTF) {
                    alert('Please select the correct answer for True/False question.');
                    return false;
                }
                window.createInlineTrueFalseHiddenInputs(form, correctTF.value);
            } else if (type === 'multiple_choice') {
                const correctAnswers = form.querySelectorAll('input[name="correct_answers[]"]:checked');
                if (correctAnswers.length === 0) {
                    alert('Please select at least one correct answer.');
                    return false;
                }

                const answerInputs = form.querySelectorAll('#inline-mc-answers input[name="answers[]"]');
                for (let input of answerInputs) {
                    if (input.value.trim() === '') {
                        alert('Please fill in all answer options.');
                        input.focus();
                        return false;
                    }
                }
            }

            return true;
    } catch (error) {
        console.error('Error in validateInlineQuestionForm:', error);
        return false;
    }
};

/**
 * Create hidden inputs for inline true/false questions
 */
window.createInlineTrueFalseHiddenInputs = function(form, correctValue) {
        try {
            // Clean up existing hidden inputs
            const existingHidden = form.querySelectorAll('input[type="hidden"][name^="answers"], input[type="hidden"][name^="correct_answers"]');
            existingHidden.forEach(input => input.remove());

            // Create new hidden inputs
            const hiddenContainer = document.createElement('div');
            hiddenContainer.innerHTML = `
                <input type="hidden" name="answers[]" value="True">
                <input type="hidden" name="answers[]" value="False">
                <input type="hidden" name="correct_answers[]" value="${correctValue === 'true' ? '0' : '1'}">
            `;
            form.appendChild(hiddenContainer);
    } catch (error) {
        console.error('Error in createInlineTrueFalseHiddenInputs:', error);
    }
};

/**
 * Initialize inline form submission handler
 */
function initializeInlineForm() {
        try {
            const form = document.getElementById('inlineAddQuestionForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    console.log('Inline form submit triggered');
                    if (!validateInlineQuestionForm(this)) {
                        e.preventDefault();
                        return false;
                    }
                });
                console.log('Inline form submission handler attached');
            }
    } catch (error) {
        console.error('Error in initializeInlineForm:', error);
    }
}

/**
 * Edit question function - now shows inline edit form
 */
window.editQuestion = function(questionId) {
        try {
            // Hide add form if it's open
            hideAddQuestionForm();

            // Show loading state
            const questionCard = document.querySelector(`button[onclick="editQuestion(${questionId})"]`).closest('.card');
            const originalContent = questionCard.innerHTML;

            questionCard.innerHTML = `
                <div class="card-body text-center py-4">
                    <div class="spinner-border text-primary" role="status" style="color: #9144ff !important;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Loading question data...</p>
                </div>
            `;

            fetch(`{{ route('admin.quiz.questions.edit', [$quiz->id, '__QUESTION_ID__']) }}`.replace('__QUESTION_ID__', questionId))
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Replace the question card with edit form
                        questionCard.innerHTML = `
                            <div class="card-header" style="background: linear-gradient(135deg, rgba(145, 68, 255, 0.15), rgba(145, 68, 255, 0.1)); border-bottom: 1px solid rgba(145, 68, 255, 0.2);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0" style="color: #9144ff;">
                                        <i class="fas fa-edit mr-2"></i>Edit Question
                                    </h5>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="cancelEditQuestion(${questionId}, \`${btoa(originalContent)}\`)">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="${`{{ route('admin.quiz.questions.update', [$quiz->id, '__QUESTION_ID__']) }}`.replace('__QUESTION_ID__', questionId)}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    ${data.html}
                                    <div class="form-group mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Question
                                        </button>
                                        <button type="button" class="btn btn-secondary ml-2" onclick="cancelEditQuestion(${questionId}, \`${btoa(originalContent)}\`)">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        `;

                        // Scroll to the edit form
                        questionCard.scrollIntoView({ behavior: 'smooth', block: 'center' });

                        // Focus on the question textarea
                        setTimeout(() => {
                            const questionTextarea = questionCard.querySelector('textarea[name="question"]');
                            if (questionTextarea) {
                                questionTextarea.focus();
                            }
                        }, 300);

                    } else {
                        const errorMessage = data.message || 'Error loading question data';
                        console.error('Server error:', errorMessage);
                        alert(errorMessage);
                        questionCard.innerHTML = originalContent;
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    let errorMessage = 'Error loading question data';
                    if (error.message.includes('HTTP error')) {
                        errorMessage += '. Server returned an error response.';
                    } else if (error.message.includes('Failed to fetch')) {
                        errorMessage += '. Network connection failed.';
                    } else {
                        errorMessage += ': ' + error.message;
                    }
                    alert(errorMessage);
                    questionCard.innerHTML = originalContent;
                });
    } catch (error) {
        console.error('Error in editQuestion:', error);
    }
};

/**
 * Cancel edit question and restore original content
 */
window.cancelEditQuestion = function(questionId, encodedOriginalContent) {
        try {
            const questionCard = document.querySelector(`button[onclick*="cancelEditQuestion(${questionId}"]`).closest('.card');
            const originalContent = atob(encodedOriginalContent);
            questionCard.innerHTML = originalContent;
    } catch (error) {
        console.error('Error in cancelEditQuestion:', error);
        // Fallback: reload the page
        window.location.reload();
    }
};

/**
 * Delete question function
 */
window.deleteQuestion = function(questionId) {
        try {
            document.getElementById('deleteQuestionForm').action = `{{ route('admin.quiz.questions.destroy', [$quiz->id, '__QUESTION_ID__']) }}`.replace('__QUESTION_ID__', questionId);
            if (typeof $ !== 'undefined') {
                $('#deleteQuestionModal').modal('show');
            }
    } catch (error) {
        console.error('Error in deleteQuestion:', error);
    }
};

// Initialize the inline quiz system
function initializeInlineQuizSystem() {
    try {
        console.log('Initializing inline quiz system...');

        // Initialize the inline form
        initializeInlineForm();

        console.log('Inline quiz system initialization completed');

    } catch (error) {
        console.error('Error in initializeInlineQuizSystem:', error);
    }
}

// Test if the function is available immediately
console.log('showAddQuestionForm function available:', typeof window.showAddQuestionForm);

// Also test the function directly
if (typeof window.showAddQuestionForm === 'function') {
    console.log('✅ showAddQuestionForm is properly defined');
} else {
    console.error('❌ showAddQuestionForm is not defined');
}

// Initialize when DOM is ready
$(document).ready(function() {
    console.log('DOM ready, initializing quiz system');
    initializeInlineQuizSystem();
});

console.log('Quiz script loaded successfully');
</script>
@endpush