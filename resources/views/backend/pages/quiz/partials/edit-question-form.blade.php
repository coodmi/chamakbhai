<div class="form-group">
    <label for="edit_question" class="required">Question</label>
    <textarea name="question" id="edit_question" rows="3"
              class="form-control" required placeholder="Enter your question here...">{{ $question->question }}</textarea>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="edit_points" class="required">Points</label>
            <input type="number" name="points" id="edit_points"
                   class="form-control" value="{{ $question->points }}" min="1" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="required">Question Type</label>
            <div class="form-control-plaintext">
                <span class="badge badge-primary" style="background-color: #9144ff; font-size: 14px; padding: 8px 12px;">
                    <i class="fas fa-{{ $question->type == 'multiple_choice' ? 'list-ul' : 'check-circle' }} mr-1"></i>
                    {{ $question->type == 'multiple_choice' ? 'Multiple Choice' : 'True/False' }}
                </span>
            </div>
            <input type="hidden" name="type" value="{{ $question->type }}">
        </div>
    </div>
</div>

<div class="answer-container">
    @if($question->type == 'multiple_choice')
        <h6 class="mb-3" style="color: #9144ff;">
            <i class="fas fa-list-ul mr-2"></i>Multiple Choice Options
        </h6>
        <div id="edit-multiple-choice-answers">
            @foreach($question->answers as $index => $answer)
                <div class="answer-option mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <input type="checkbox" name="correct_answers[]" value="{{ $index }}"
                                       {{ $answer->is_correct ? 'checked' : '' }} title="Mark as correct answer">
                            </div>
                        </div>
                        <input type="text" name="answers[]" class="form-control"
                               value="{{ $answer->answer }}" placeholder="Answer option {{ $index + 1 }}" maxlength="255" required>
                        @if($index > 1)
                            <div class="input-group-append">
                                <button type="button" class="quiz-btn quiz-btn-danger quiz-btn-sm" onclick="removeEditAnswerOption(this)" title="Remove this option">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
            <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addEditAnswerOption()">
                <i class="fas fa-plus"></i> Add Option
            </button>
            <div class="alert alert-info" style="background: rgba(145, 68, 255, 0.1); border-color: rgba(145, 68, 255, 0.2); color: #9144ff;">
                <i class="fas fa-info-circle mr-2"></i>
                Check the boxes next to correct answers. You can select multiple correct answers.
            </div>
        </div>
    @else
        <h6 class="mb-3" style="color: #9144ff;">
            <i class="fas fa-check-circle mr-2"></i>True/False Options
        </h6>
        <div id="edit-true-false-answers">
            <div class="form-group">
                <label class="required">Select the Correct Answer</label>
                <div class="form-check form-check-inline mr-4">
                    <input class="form-check-input" type="radio" name="correct_tf" value="true" id="edit_true_option"
                           {{ ($question->answers->where('answer', 'True')->first() && $question->answers->where('answer', 'True')->first()->is_correct) ? 'checked' : '' }}>
                    <label class="form-check-label" for="edit_true_option">
                        <i class="fas fa-check text-success mr-1"></i>True
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="correct_tf" value="false" id="edit_false_option"
                           {{ ($question->answers->where('answer', 'False')->first() && $question->answers->where('answer', 'False')->first()->is_correct) ? 'checked' : '' }}>
                    <label class="form-check-label" for="edit_false_option">
                        <i class="fas fa-times text-danger mr-1"></i>False
                    </label>
                </div>
            </div>
            <div class="alert alert-info" style="background: rgba(145, 68, 255, 0.1); border-color: rgba(145, 68, 255, 0.2); color: #9144ff;">
                <i class="fas fa-info-circle mr-2"></i>
                Select whether the statement is true or false.
            </div>
        </div>
    @endif
</div>

<script>
let editAnswerOptionCount = {{ $question->answers->count() }};

function addEditAnswerOption() {
    const container = document.getElementById('edit-multiple-choice-answers');
    if (!container) return;

    const addButton = container.querySelector('button');
    const currentCount = container.querySelectorAll('.answer-option').length;

    const newOption = document.createElement('div');
    newOption.className = 'answer-option mb-3';
    newOption.innerHTML = `
        <div class="input-group">
            <div class="input-group-prepend">
                <div class="input-group-text">
                    <input type="checkbox" name="correct_answers[]" value="${currentCount}" title="Mark as correct answer">
                </div>
            </div>
            <input type="text" name="answers[]" class="form-control" placeholder="Answer option ${currentCount + 1}" maxlength="255" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeEditAnswerOption(this)" title="Remove this option">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;

    container.insertBefore(newOption, addButton.parentElement);
}

function removeEditAnswerOption(button) {
    const answerOptions = document.querySelectorAll('#edit-multiple-choice-answers .answer-option');

    if (answerOptions.length <= 2) {
        alert('You must have at least 2 answer options.');
        return;
    }

    button.closest('.answer-option').remove();
}

// Handle form submission validation
setTimeout(function() {
    const editForm = document.querySelector('form[action*="questions"]');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            const type = document.querySelector('input[name="type"]').value;

            if (type === 'true_false') {
                // For True/False questions, just validate that an option is selected
                // The controller will handle creating the answers based on correct_tf
                const correctTF = document.querySelector('input[name="correct_tf"]:checked');
                if (!correctTF) {
                    e.preventDefault();
                    alert('Please select the correct answer for True/False question.');
                    return;
                }

                // Remove any existing hidden inputs that might interfere
                const existingHidden = this.querySelectorAll('input[type="hidden"][name^="answers"], input[type="hidden"][name^="correct_answers"]');
                existingHidden.forEach(input => input.remove());

                // No need to create hidden inputs - controller handles correct_tf directly
            } else {
                // For multiple choice, validate that at least one answer is marked as correct
                const correctAnswers = this.querySelectorAll('input[name="correct_answers[]"]:checked');
                if (correctAnswers.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one correct answer.');
                    return;
                }

                // Validate that all answer fields are filled
                const answerInputs = this.querySelectorAll('input[name="answers[]"]');
                for (let input of answerInputs) {
                    if (input.value.trim() === '') {
                        e.preventDefault();
                        alert('Please fill in all answer options.');
                        input.focus();
                        return;
                    }
                }
            }
        });
    }
}, 100);
</script>
