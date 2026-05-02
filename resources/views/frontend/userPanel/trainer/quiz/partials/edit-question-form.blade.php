<div class="modal fade" id="editQuestionModal" tabindex="-1" role="dialog" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 16px; border: 1px solid rgba(145, 68, 255, 0.1); box-shadow: 0 8px 32px rgba(145, 68, 255, 0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05)); border-bottom: 1px solid rgba(145, 68, 255, 0.2); border-radius: 16px 16px 0 0; padding: 20px 25px;">
                <h5 class="modal-title" id="editQuestionModalLabel" style="color: #9144ff; font-weight: 600; margin: 0;">
                    <i class="fas fa-edit mr-2"></i>Edit Question
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #9144ff; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('trainer.quiz.questions.update', [$question->quiz_id, $question->id]) }}" method="POST" id="editQuestionForm">
                @csrf
                @method('PUT')
                <div class="modal-body" style="padding: 25px; background: white;">
                    <div class="form-group">
                        <label for="edit_question" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; font-size: 14px;">Question <span class="text-danger">*</span></label>
                        <textarea name="question" id="edit_question" rows="3"
                                  class="form-control" required
                                  style="border: 2px solid rgba(145, 68, 255, 0.1); border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                  placeholder="Enter your question here...">{{ $question->question }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_points" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; font-size: 14px;">Points <span class="text-danger">*</span></label>
                                <input type="number" name="points" id="edit_points"
                                       class="form-control" value="{{ $question->points }}"
                                       style="border: 2px solid rgba(145, 68, 255, 0.1); border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                       min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #1f2937; margin-bottom: 8px; font-size: 14px;">Question Type</label>
                                <div class="form-control-plaintext">
                                    <span class="badge" style="background: linear-gradient(135deg, #9144ff, #7c3aed); color: white; padding: 8px 12px; border-radius: 6px; font-size: 12px;">
                                        <i class="fas fa-question-circle mr-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $question->type)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($question->type === 'multiple_choice')
                        <div class="form-group">
                            <h6 class="mb-3" style="color: #9144ff; font-weight: 600;">
                                <i class="fas fa-list-ul mr-2"></i>Multiple Choice Options
                            </h6>
                            <div id="edit-mc-answers">
                                @foreach($question->answers as $index => $answer)
                                    <div class="answer-option mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text" style="background: rgba(145, 68, 255, 0.1); border: 2px solid rgba(145, 68, 255, 0.1); border-right: none;">
                                                    <input type="checkbox" name="correct_answers[]" value="{{ $index }}"
                                                           {{ $answer->is_correct ? 'checked' : '' }}
                                                           title="Mark as correct answer">
                                                </div>
                                            </div>
                                            <input type="text" name="answers[]" class="form-control"
                                                   value="{{ $answer->answer }}"
                                                   style="border: 2px solid rgba(145, 68, 255, 0.1); border-left: none; border-right: none;"
                                                   placeholder="Answer option {{ $index + 1 }}"
                                                   maxlength="255" required>
                                            @if($index >= 2)
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-danger"
                                                            style="border: 2px solid rgba(239, 68, 68, 0.2); border-left: none;"
                                                            onclick="removeEditAnswerOption(this)" title="Remove option">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn mb-3" onclick="addEditAnswerOption()"
                                    style="background: linear-gradient(135deg, #6b7280, #4b5563); color: white; border: none; padding: 8px 16px; border-radius: 6px;">
                                <i class="fas fa-plus"></i> Add Option
                            </button>
                            <div class="alert" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); color: #1e40af; border-radius: 8px;">
                                <i class="fas fa-info-circle mr-2"></i>
                                Check the boxes next to correct answers. You can select multiple correct answers.
                            </div>
                        </div>
                    @elseif($question->type === 'true_false')
                        <div class="form-group">
                            <h6 class="mb-3" style="color: #9144ff; font-weight: 600;">
                                <i class="fas fa-check-circle mr-2"></i>True/False Options
                            </h6>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #1f2937; margin-bottom: 12px; font-size: 14px;">Select the Correct Answer <span class="text-danger">*</span></label>
                                @php
                                    $correctAnswer = $question->answers->where('is_correct', true)->first();
                                    $isTrue = $correctAnswer && $correctAnswer->answer === 'True';
                                @endphp
                                <div style="display: flex; gap: 20px; margin-top: 10px;">
                                    <div class="form-check" style="padding: 12px 20px; border: 2px solid rgba(16, 185, 129, 0.2); border-radius: 8px; background: rgba(16, 185, 129, 0.05);">
                                        <input class="form-check-input" type="radio" name="correct_tf" value="true"
                                               id="edit_true_option" {{ $isTrue ? 'checked' : '' }}>
                                        <label class="form-check-label" for="edit_true_option" style="color: #10b981; font-weight: 500; margin-left: 8px;">
                                            <i class="fas fa-check mr-1"></i>True
                                        </label>
                                    </div>
                                    <div class="form-check" style="padding: 12px 20px; border: 2px solid rgba(239, 68, 68, 0.2); border-radius: 8px; background: rgba(239, 68, 68, 0.05);">
                                        <input class="form-check-input" type="radio" name="correct_tf" value="false"
                                               id="edit_false_option" {{ !$isTrue ? 'checked' : '' }}>
                                        <label class="form-check-label" for="edit_false_option" style="color: #ef4444; font-weight: 500; margin-left: 8px;">
                                            <i class="fas fa-times mr-1"></i>False
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="alert" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); color: #1e40af; border-radius: 8px; margin-top: 15px;">
                                <i class="fas fa-info-circle mr-2"></i>
                                Select whether the statement is true or false.
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid rgba(145, 68, 255, 0.1); border-radius: 0 0 16px 16px; padding: 20px 25px;">
                    <button type="button" class="btn" data-dismiss="modal"
                            style="background: linear-gradient(135deg, #6b7280, #4b5563); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 500;">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn"
                            style="background: linear-gradient(135deg, #9144ff, #7c3aed); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 500; margin-left: 10px;">
                        <i class="fas fa-save"></i> Update Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Modal specific styles */
#editQuestionModal .form-control:focus {
    border-color: #9144ff !important;
    box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1) !important;
    outline: none !important;
}

#editQuestionModal .btn:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

#editQuestionModal .form-check-input:checked {
    background-color: #9144ff;
    border-color: #9144ff;
}

#editQuestionModal .input-group-text {
    transition: all 0.2s ease;
}

#editQuestionModal .answer-option:hover .input-group-text {
    background: rgba(145, 68, 255, 0.15) !important;
}
</style>

<script>
var editAnswerOptionCount = {{ $question->answers->count() }};

function addEditAnswerOption() {
    const answersContainer = document.getElementById('edit-mc-answers');
    if (!answersContainer) return;

    const newOption = document.createElement('div');
    newOption.className = 'answer-option mb-3';
    newOption.innerHTML = `
        <div class="input-group">
            <div class="input-group-prepend">
                <div class="input-group-text" style="background: rgba(145, 68, 255, 0.1); border: 2px solid rgba(145, 68, 255, 0.1); border-right: none;">
                    <input type="checkbox" name="correct_answers[]" value="${editAnswerOptionCount}" title="Mark as correct answer">
                </div>
            </div>
            <input type="text" name="answers[]" class="form-control"
                   style="border: 2px solid rgba(145, 68, 255, 0.1); border-left: none; border-right: none;"
                   placeholder="Answer option ${editAnswerOptionCount + 1}" maxlength="255" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-outline-danger"
                        style="border: 2px solid rgba(239, 68, 68, 0.2); border-left: none;"
                        onclick="removeEditAnswerOption(this)" title="Remove option">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;

    answersContainer.appendChild(newOption);
    editAnswerOptionCount++;
}

function removeEditAnswerOption(button) {
    const answerOption = button.closest('.answer-option');
    const answersContainer = document.getElementById('edit-mc-answers');
    
    if (answerOption && answersContainer && answersContainer.children.length > 2) {
        answerOption.remove();
    } else {
        alert('You must have at least 2 answer options.');
    }
}

// Form validation and submission for edit question form
document.getElementById('editQuestionForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Always prevent default to handle via AJAX

    const questionText = document.getElementById('edit_question').value.trim();

    if (!questionText) {
        alert('Please enter a question.');
        document.getElementById('edit_question').focus();
        return;
    }

    const questionType = '{{ $question->type }}';

    if (questionType === 'multiple_choice') {
        const answers = Array.from(document.querySelectorAll('#edit-mc-answers input[name="answers[]"]'))
            .map(input => input.value.trim())
            .filter(value => value !== '');

        const correctAnswers = document.querySelectorAll('#edit-mc-answers input[name="correct_answers[]"]:checked');

        if (answers.length < 2) {
            alert('Please provide at least 2 answer options.');
            return;
        }

        if (correctAnswers.length === 0) {
            alert('Please select at least one correct answer.');
            return;
        }
    } else if (questionType === 'true_false') {
        const selectedAnswer = document.querySelector('input[name="correct_tf"]:checked');

        if (!selectedAnswer) {
            alert('Please select the correct answer (True or False).');
            return;
        }

        // Create hidden inputs for true/false
        const hiddenInputs = document.createElement('div');
        hiddenInputs.innerHTML = `
            <input type="hidden" name="answers[]" value="True">
            <input type="hidden" name="answers[]" value="False">
        `;

        if (selectedAnswer.value === 'true') {
            hiddenInputs.innerHTML += '<input type="hidden" name="correct_answers[]" value="0">';
        } else {
            hiddenInputs.innerHTML += '<input type="hidden" name="correct_answers[]" value="1">';
        }

        this.appendChild(hiddenInputs);
    }

    // Submit form via AJAX
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;

    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    submitButton.disabled = true;

    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#editQuestionModal').modal('hide');
            location.reload(); // Reload to show updated question
        } else {
            alert('Error updating question: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error updating question:', error);
        alert('Error updating question. Please try again.');
    })
    .finally(() => {
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
    });
});
</script>
