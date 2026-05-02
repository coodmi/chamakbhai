@extends('frontend.master')

@section('title', 'Manage Questions: ' . $quiz->title)

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Override any existing quiz styles */
    .quiz-system-override {
        all: unset;
    }
    /* Force override existing styles */
    .trainer-dashboard .main-content .questions-container,
    .trainer-dashboard .questions-container {
        background: #f8fafc !important;
        min-height: 100vh !important;
        padding: 20px 0 !important;
    }

    /* Override existing question card styles */
    .trainer-dashboard .question-card,
    .trainer-dashboard .main-content .question-card {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08) !important;
        transition: all 0.3s ease !important;
        margin-bottom: 20px !important;
        overflow: hidden !important;
    }

    .trainer-dashboard .question-card:hover,
    .trainer-dashboard .main-content .question-card:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.12) !important;
    }

    .trainer-dashboard .question-card .card-header,
    .trainer-dashboard .main-content .question-card .card-header {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05)) !important;
        border-bottom: 1px solid rgba(145, 68, 255, 0.2) !important;
        border-radius: 16px 16px 0 0 !important;
        padding: 20px 25px !important;
    }

    .trainer-dashboard .question-card .card-body,
    .trainer-dashboard .main-content .question-card .card-body {
        padding: 25px !important;
        background: white !important;
    }

    .questions-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        padding: 25px 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
    }

    .page-title {
        color: var(--primary-color);
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .quiz-info-card {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .quiz-info-title {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quiz-info-text {
        color: var(--text-secondary);
        font-size: 14px;
        margin: 0;
    }

    .trainer-dashboard .quiz-btn,
    .trainer-dashboard .main-content .quiz-btn {
        background: linear-gradient(135deg, #9144ff, #7c3aed) !important;
        color: white !important;
        border: none !important;
        padding: 10px 20px !important;
        border-radius: 8px !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        transition: all 0.3s ease !important;
        font-size: 14px !important;
        cursor: pointer !important;
    }

    .trainer-dashboard .quiz-btn:hover,
    .trainer-dashboard .main-content .quiz-btn:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3) !important;
        color: white !important;
        text-decoration: none !important;
    }

    .trainer-dashboard .quiz-btn-secondary,
    .trainer-dashboard .main-content .quiz-btn-secondary {
        background: linear-gradient(135deg, #6b7280, #4b5563) !important;
    }

    .trainer-dashboard .quiz-btn-success,
    .trainer-dashboard .main-content .quiz-btn-success {
        background: linear-gradient(135deg, #10b981, #059669) !important;
    }

    .trainer-dashboard .quiz-btn-warning,
    .trainer-dashboard .main-content .quiz-btn-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    }

    .trainer-dashboard .quiz-btn-danger,
    .trainer-dashboard .main-content .quiz-btn-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    }

    .breadcrumb-nav {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .breadcrumb {
        margin: 0;
        background: none;
        padding: 0;
    }

    .breadcrumb-item {
        color: var(--text-secondary);
        font-size: 14px;
    }

    .breadcrumb-item.active {
        color: var(--primary-color);
        font-weight: 500;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        color: var(--text-muted);
    }

    .alert {
        border: none;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        border-left: 4px solid;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
        border-left-color: var(--success-color);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger-color);
        border-left-color: var(--danger-color);
    }

    /* Add Question Form Enhancements */
    .trainer-dashboard #addQuestionSection .card,
    .trainer-dashboard .main-content #addQuestionSection .card {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08) !important;
        border-radius: 16px !important;
    }

    .trainer-dashboard #addQuestionSection .card-header,
    .trainer-dashboard .main-content #addQuestionSection .card-header {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05)) !important;
        border-bottom: 1px solid rgba(145, 68, 255, 0.2) !important;
        border-radius: 16px 16px 0 0 !important;
        padding: 20px 25px !important;
    }

    .trainer-dashboard #addQuestionSection .card-body,
    .trainer-dashboard .main-content #addQuestionSection .card-body {
        padding: 25px !important;
        background: white !important;
    }

    /* Override form controls */
    .trainer-dashboard .form-control,
    .trainer-dashboard .main-content .form-control {
        border: 2px solid rgba(145, 68, 255, 0.1) !important;
        border-radius: 8px !important;
        padding: 12px 15px !important;
        transition: all 0.3s ease !important;
        background: rgba(255, 255, 255, 0.8) !important;
    }

    .trainer-dashboard .form-control:focus,
    .trainer-dashboard .main-content .form-control:focus {
        border-color: #9144ff !important;
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1) !important;
        outline: none !important;
        background: white !important;
    }

    /* Question Cards */
    .question-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .question-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.12);
    }

    .question-card .card-header {
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.1), rgba(145, 68, 255, 0.05));
        border-bottom: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 16px 16px 0 0;
        padding: 20px 25px;
    }

    .trainer-dashboard .question-number,
    .trainer-dashboard .main-content .question-number {
        color: #9144ff !important;
        font-weight: 600 !important;
        font-size: 16px !important;
        margin: 0 !important;
    }

    .trainer-dashboard .question-meta,
    .trainer-dashboard .main-content .question-meta {
        color: #6b7280 !important;
        font-size: 12px !important;
        margin: 0 !important;
    }

    .trainer-dashboard .question-text,
    .trainer-dashboard .main-content .question-text {
        font-weight: 600 !important;
        color: #1f2937 !important;
        margin-bottom: 15px !important;
        font-size: 16px !important;
        line-height: 1.5 !important;
    }

    .trainer-dashboard .answer-item,
    .trainer-dashboard .main-content .answer-item {
        padding: 12px 15px !important;
        border-radius: 8px !important;
        background: rgba(145, 68, 255, 0.05) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        margin-bottom: 8px !important;
        transition: all 0.2s ease !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        font-size: 14px !important;
        color: #374151 !important;
    }

    .trainer-dashboard .answer-item.correct,
    .trainer-dashboard .main-content .answer-item.correct {
        background: rgba(16, 185, 129, 0.1) !important;
        border-color: rgba(16, 185, 129, 0.2) !important;
        color: #10b981 !important;
        font-weight: 500 !important;
    }

    .trainer-dashboard .answer-item:hover,
    .trainer-dashboard .main-content .answer-item:hover {
        background: rgba(145, 68, 255, 0.1) !important;
        transform: translateX(2px) !important;
    }

    .trainer-dashboard .answer-item.correct:hover,
    .trainer-dashboard .main-content .answer-item.correct:hover {
        background: rgba(16, 185, 129, 0.15) !important;
    }

    .trainer-dashboard .question-actions,
    .trainer-dashboard .main-content .question-actions {
        display: flex !important;
        gap: 8px !important;
        align-items: center !important;
    }

    .trainer-dashboard .question-action-btn,
    .trainer-dashboard .main-content .question-action-btn {
        width: 36px !important;
        height: 36px !important;
        border-radius: 8px !important;
        border: none !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 14px !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
        cursor: pointer !important;
    }

    .trainer-dashboard .question-action-btn:hover,
    .trainer-dashboard .main-content .question-action-btn:hover {
        transform: translateY(-1px) !important;
        text-decoration: none !important;
    }

    .trainer-dashboard .question-action-btn.edit,
    .trainer-dashboard .main-content .question-action-btn.edit {
        background: rgba(245, 158, 11, 0.1) !important;
        color: #f59e0b !important;
    }
    .trainer-dashboard .question-action-btn.delete,
    .trainer-dashboard .main-content .question-action-btn.delete {
        background: rgba(239, 68, 68, 0.1) !important;
        color: #ef4444 !important;
    }

    .trainer-dashboard .question-action-btn:hover.edit,
    .trainer-dashboard .main-content .question-action-btn:hover.edit {
        background: rgba(245, 158, 11, 0.2) !important;
        color: #d97706 !important;
    }
    .trainer-dashboard .question-action-btn:hover.delete,
    .trainer-dashboard .main-content .question-action-btn:hover.delete {
        background: rgba(239, 68, 68, 0.2) !important;
        color: #dc2626 !important;
    }

    .no-questions {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .no-questions i {
        font-size: 64px;
        color: rgba(145, 68, 255, 0.3);
        margin-bottom: 20px;
    }

    .no-questions h4 {
        color: var(--text-primary);
        margin-bottom: 10px;
    }

    /* Dropdown Enhancements */
    .dropdown-menu {
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(145, 68, 255, 0.15);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .dropdown-item {
        padding: 12px 20px;
        transition: all 0.2s ease;
        border-radius: 8px;
        margin: 4px 8px;
    }

    .dropdown-item:hover {
        background: rgba(145, 68, 255, 0.1);
        color: var(--primary-color);
    }

    /* Form Enhancements */
    .form-control {
        border: 2px solid rgba(145, 68, 255, 0.1);
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
        outline: none;
    }

    /* Dropdown Styling */
    .trainer-dashboard .dropdown-menu,
    .trainer-dashboard .main-content .dropdown-menu {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        border: 1px solid rgba(145, 68, 255, 0.1) !important;
        border-radius: 12px !important;
        box-shadow: 0 8px 32px rgba(145, 68, 255, 0.15) !important;
        padding: 8px 0 !important;
        margin-top: 8px !important;
    }

    .trainer-dashboard .dropdown-item,
    .trainer-dashboard .main-content .dropdown-item {
        padding: 12px 20px !important;
        color: #374151 !important;
        font-weight: 500 !important;
        transition: all 0.2s ease !important;
        border-radius: 0 !important;
    }

    .trainer-dashboard .dropdown-item:hover,
    .trainer-dashboard .main-content .dropdown-item:hover {
        background: rgba(145, 68, 255, 0.1) !important;
        color: #9144ff !important;
        text-decoration: none !important;
    }

    .trainer-dashboard .dropdown-divider,
    .trainer-dashboard .main-content .dropdown-divider {
        border-color: rgba(145, 68, 255, 0.1) !important;
        margin: 8px 0 !important;
    }

    /* Ensure dropdown positioning works */
    .trainer-dashboard .dropdown,
    .trainer-dashboard .main-content .dropdown {
        position: relative !important;
    }

    .trainer-dashboard .dropdown-menu.show,
    .trainer-dashboard .main-content .dropdown-menu.show {
        display: block !important;
    }

    /* Fix dropdown menu positioning */
    .trainer-dashboard .dropdown-menu-right,
    .trainer-dashboard .main-content .dropdown-menu-right {
        right: 0 !important;
        left: auto !important;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .questions-header {
            padding: 20px;
        }

        .question-card .card-header {
            padding: 15px 20px;
        }

        .question-actions {
            flex-wrap: wrap;
        }

        .quiz-btn {
            font-size: 12px;
            padding: 8px 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
  <div class="container-fluid custom-container">
    <div class="row">
      @include('frontend.userPanel.trainer.trainerNavbar')
      <div class="col-md-9 col-lg-10">
        <span class="openNav" onclick="openNav()"><i class="fas fa-bars"></i></span>
        <div class="main-content">
          <!-- Breadcrumb -->
          <nav class="breadcrumb-nav">
              <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                      <a href="{{ route('trainer.quiz.index') }}">Quiz Management</a>
                  </li>
                  <li class="breadcrumb-item">
                      <a href="{{ route('trainer.quiz.show', $quiz->id) }}">{{ $quiz->title }}</a>
                  </li>
                  <li class="breadcrumb-item active">Manage Questions</li>
              </ol>
          </nav>

          <!-- Success/Error Messages -->
          @if(session('success'))
              <div class="alert alert-success">
                  <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
              </div>
          @endif

          @if(session('error'))
              <div class="alert alert-danger">
                  <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
              </div>
          @endif

          <!-- Questions Header -->
          <div class="questions-header">
              <div class="d-flex justify-content-between align-items-center">
                  <div>
                      <h1 class="page-title">
                          <i class="fas fa-question-circle"></i>
                          Manage Questions: {{ $quiz->title }}
                      </h1>
                      <p class="text-muted mb-0">Add, edit, and organize quiz questions</p>
                  </div>
                  <div class="d-flex gap-2">
                      <div class="dropdown">
                          <button class="quiz-btn dropdown-toggle" type="button" id="addQuestionDropdown"
                                  data-bs-toggle="dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                  onclick="toggleAddQuestionDropdown(event)">
                              <i class="fas fa-plus"></i> Add Question
                          </button>
                          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="addQuestionDropdown" id="addQuestionDropdownMenu">
                              <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('multiple_choice')">
                                  <i class="fas fa-list-ul mr-2" style="color: #9144ff;"></i>Multiple Choice Question
                              </a>
                              <div class="dropdown-divider"></div>
                              <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('true_false')">
                                  <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>True/False Question
                              </a>
                          </div>
                      </div>
                      <!-- Fallback buttons if dropdown doesn't work -->
                      <div class="d-none" id="fallbackButtons">
                          <button class="quiz-btn mr-2" onclick="showAddQuestionForm('multiple_choice')" title="Add Multiple Choice Question">
                              <i class="fas fa-list-ul"></i> Multiple Choice
                          </button>
                          <button class="quiz-btn quiz-btn-success" onclick="showAddQuestionForm('true_false')" title="Add True/False Question">
                              <i class="fas fa-check-circle"></i> True/False
                          </button>
                      </div>

                      <!-- Alternative: Always show both dropdown and buttons for testing -->
                      <div class="d-none" id="alwaysVisibleButtons" style="margin-left: 10px;">
                          <small class="text-muted d-block mb-2">Alternative:</small>
                          <button class="quiz-btn quiz-btn-secondary mr-1" onclick="showAddQuestionForm('multiple_choice')" style="font-size: 12px; padding: 6px 12px;">
                              <i class="fas fa-list-ul"></i> MC
                          </button>
                          <button class="quiz-btn quiz-btn-success" onclick="showAddQuestionForm('true_false')" style="font-size: 12px; padding: 6px 12px;">
                              <i class="fas fa-check-circle"></i> T/F
                          </button>
                      </div>
                      <a href="{{ route('trainer.quiz.show', $quiz->id) }}" class="quiz-btn quiz-btn-secondary">
                          <i class="fas fa-arrow-left"></i> Back to Quiz
                      </a>

                      <!-- Debug button to show alternative buttons if dropdown fails -->
                      <button class="quiz-btn quiz-btn-warning d-none" id="showAlternativeBtn" onclick="showAlternativeButtons()"
                              style="font-size: 11px; padding: 6px 10px; margin-left: 5px;" title="Show alternative add buttons">
                          <i class="fas fa-tools"></i> Alt
                      </button>
                  </div>
              </div>
          </div>

          <!-- Quiz Info -->
          <div class="quiz-info-card">
              <div class="quiz-info-title">
                  <i class="fas fa-info-circle"></i>
                  Quiz Information
              </div>
              <div class="row">
                  <div class="col-md-3">
                      <strong>Course:</strong> {{ $quiz->course->title ?? 'N/A' }}
                  </div>
                  <div class="col-md-3">
                      <strong>Lesson:</strong> {{ $quiz->lesson->title ?? 'General Quiz' }}
                  </div>
                  <div class="col-md-3">
                      <strong>Passing Score:</strong> {{ $quiz->passing_score }}%
                  </div>
                  <div class="col-md-3">
                      <strong>Questions:</strong> {{ $quiz->questions->count() }}
                  </div>
              </div>
          </div>

          <!-- Add Question Form Section -->
          <div id="addQuestionSection" class="mb-4" style="display: none;">
              <div class="card">
                  <div class="card-header">
                      <div class="d-flex justify-content-between align-items-center">
                          <h5 class="mb-0">
                              <i class="fas fa-plus-circle mr-2"></i>
                              <span id="addQuestionTitle">Add New Question</span>
                          </h5>
                          <button type="button" class="quiz-btn quiz-btn-secondary" onclick="hideAddQuestionForm()">
                              <i class="fas fa-times"></i> Cancel
                          </button>
                      </div>
                  </div>
                  <div class="card-body">
                      <form action="{{ route('trainer.quiz.questions.store', $quiz->id) }}" method="POST" id="inlineAddQuestionForm">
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
                                  <button type="button" class="quiz-btn quiz-btn-secondary mb-3" onclick="addInlineAnswerOption()">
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
                              <button type="submit" class="quiz-btn">
                                  <i class="fas fa-plus"></i> Add Question
                              </button>
                              <button type="button" class="quiz-btn quiz-btn-secondary ml-2" onclick="hideAddQuestionForm()">
                                  <i class="fas fa-times"></i> Cancel
                              </button>
                          </div>
                      </form>
                  </div>
              </div>
          </div>

          <!-- Questions List -->
          @if($quiz->questions->count() > 0)
              <div class="questions-list">
                  @foreach($quiz->questions as $index => $question)
                      <div class="question-card">
                          <div class="card-header">
                              <div class="d-flex justify-content-between align-items-center">
                                  <div>
                                      <h6 class="question-number mb-1">Question {{ $index + 1 }}</h6>
                                      <small class="question-meta">
                                          Type: {{ ucfirst(str_replace('_', ' ', $question->type)) }} |
                                          Points: {{ $question->points }}
                                      </small>
                                  </div>
                                  <div class="question-actions">
                                      <button type="button" class="question-action-btn edit"
                                              onclick="editQuestion({{ $question->id }})" title="Edit Question">
                                          <i class="fas fa-edit"></i>
                                      </button>
                                      <button type="button" class="question-action-btn delete"
                                              onclick="deleteQuestion({{ $question->id }})" title="Delete Question">
                                          <i class="fas fa-trash"></i>
                                      </button>
                                  </div>
                              </div>
                          </div>
                          <div class="card-body">
                              <div class="question-text">
                                  {{ $question->question }}
                              </div>
                              <div class="answers-list">
                                  <h6 class="mb-3" style="color: #9144ff;">
                                      <i class="fas fa-list-ul mr-2"></i>Answers:
                                  </h6>
                                  @foreach($question->answers as $answer)
                                      <div class="answer-item {{ $answer->is_correct ? 'correct' : '' }}">
                                          @if($answer->is_correct)
                                              <i class="fas fa-check-circle" style="color: #10b981;"></i>
                                          @else
                                              <i class="fas fa-circle text-muted"></i>
                                          @endif
                                          <span>{{ $answer->answer }}</span>
                                      </div>
                                  @endforeach
                              </div>
                          </div>
                      </div>
                  @endforeach
              </div>
          @else
              <div class="no-questions">
                  <i class="fas fa-question-circle"></i>
                  <h4>No Questions Added Yet</h4>
                  <p class="text-muted mb-4">Select a question type from the "Add Question" dropdown above to create your first question.</p>
                  <div class="dropdown">
                      <button class="quiz-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                              onclick="toggleAddQuestionDropdown(event)">
                          <i class="fas fa-plus"></i> Add Your First Question
                      </button>
                      <div class="dropdown-menu" id="firstQuestionDropdownMenu">
                          <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('multiple_choice')">
                              <i class="fas fa-list-ul mr-2" style="color: #9144ff;"></i>Multiple Choice Question
                          </a>
                          <div class="dropdown-divider"></div>
                          <a class="dropdown-item" href="javascript:void(0);" onclick="showAddQuestionForm('true_false')">
                              <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>True/False Question
                          </a>
                      </div>
                  </div>
              </div>
          @endif
        </div>
      </div>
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
// Quiz Question Management Script
console.log('Quiz script loading...');

// Global variables
var inlineAnswerOptionCount = 2;

/**
 * Toggle the add question dropdown manually (fallback for Popper.js issues)
 */
window.toggleAddQuestionDropdown = function(event) {
    event.preventDefault();
    event.stopPropagation();

    console.log('toggleAddQuestionDropdown called');

    // Find the dropdown menu - could be either one
    var button = event.target.closest('button');
    var menu = button ? button.nextElementSibling : null;

    // Fallback to specific IDs if needed
    if (!menu) {
        menu = document.getElementById('addQuestionDropdownMenu') ||
               document.getElementById('firstQuestionDropdownMenu');
    }

    if (!menu) {
        console.log('Dropdown menu not found');
        return;
    }

    // Close all other dropdowns
    document.querySelectorAll('.dropdown-menu').forEach(function(otherMenu) {
        if (otherMenu !== menu) {
            otherMenu.style.display = 'none';
            otherMenu.classList.remove('show');
        }
    });

    // Toggle current dropdown
    var isVisible = menu.style.display === 'block' || menu.classList.contains('show');

    if (isVisible) {
        menu.style.display = 'none';
        menu.classList.remove('show');
        console.log('Dropdown closed');
    } else {
        menu.style.display = 'block';
        menu.classList.add('show');

        // Position the dropdown properly
        if (button) {
            var rect = button.getBoundingClientRect();
            menu.style.position = 'absolute';
            menu.style.top = (rect.bottom + window.scrollY + 5) + 'px';

            // Check if this is the right-aligned dropdown
            if (menu.id === 'addQuestionDropdownMenu') {
                menu.style.left = (rect.right - menu.offsetWidth) + 'px';
            } else {
                menu.style.left = rect.left + 'px';
            }

            menu.style.zIndex = '1050';
        }

        console.log('Dropdown opened');
    }
};

/**
 * Show alternative buttons if dropdown is not working
 */
window.showAlternativeButtons = function() {
    console.log('Showing alternative buttons');

    var fallbackButtons = document.getElementById('fallbackButtons');
    var alwaysVisibleButtons = document.getElementById('alwaysVisibleButtons');
    var showAltBtn = document.getElementById('showAlternativeBtn');

    if (fallbackButtons) {
        fallbackButtons.classList.remove('d-none');
    }

    if (alwaysVisibleButtons) {
        alwaysVisibleButtons.classList.remove('d-none');
    }

    if (showAltBtn) {
        showAltBtn.style.display = 'none';
    }

    console.log('Alternative buttons are now visible');
};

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
            document.getElementById('inlineAddQuestionForm').reset();
            console.log('Add question form hidden');
        }
    } catch (error) {
        console.error('Error in hideAddQuestionForm:', error);
    }
};

/**
 * Add a new answer option for multiple choice questions
 */
window.addInlineAnswerOption = function() {
    try {
        const answersContainer = document.getElementById('inline-mc-answers');
        if (!answersContainer) {
            console.error('Answers container not found');
            return;
        }

        const newOption = document.createElement('div');
        newOption.className = 'answer-option mb-3';
        newOption.innerHTML = `
            <div class="input-group">
                <div class="input-group-prepend">
                    <div class="input-group-text">
                        <input type="checkbox" name="correct_answers[]" value="${inlineAnswerOptionCount}" title="Mark as correct answer">
                    </div>
                </div>
                <input type="text" name="answers[]" class="form-control" placeholder="Answer option ${inlineAnswerOptionCount + 1}" maxlength="255" required>
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-danger" onclick="removeInlineAnswerOption(this)" title="Remove option">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;

        answersContainer.appendChild(newOption);
        inlineAnswerOptionCount++;

        console.log('Added new answer option, count:', inlineAnswerOptionCount);

    } catch (error) {
        console.error('Error in addInlineAnswerOption:', error);
    }
};

/**
 * Remove an answer option
 */
window.removeInlineAnswerOption = function(button) {
    try {
        const answerOption = button.closest('.answer-option');
        const answersContainer = document.getElementById('inline-mc-answers');

        if (answerOption && answersContainer && answersContainer.children.length > 2) {
            answerOption.remove();
            console.log('Removed answer option');
        } else {
            alert('You must have at least 2 answer options.');
        }
    } catch (error) {
        console.error('Error in removeInlineAnswerOption:', error);
    }
};

/**
 * Edit a question
 */
window.editQuestion = function(questionId) {
    try {
        console.log('Edit question:', questionId);

        // Make AJAX request to get question data
        fetch(`/trainer-quiz-management/{{ $quiz->id }}/questions/${questionId}/edit`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Show edit form in modal
                    showEditQuestionModal(data.html);
                } else {
                    alert('Error loading question data: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error fetching question data:', error);
                alert('Error loading question data. Please try again. Details: ' + error.message);
            });

    } catch (error) {
        console.error('Error in editQuestion:', error);
        alert('Error in editQuestion: ' + error.message);
    }
};

/**
 * Delete a question
 */
window.deleteQuestion = function(questionId) {
    try {
        console.log('Delete question:', questionId);

        // Set the form action
        const form = document.getElementById('deleteQuestionForm');
        if (form) {
            form.action = `/trainer-quiz-management/{{ $quiz->id }}/questions/${questionId}`;
            $('#deleteQuestionModal').modal('show');
        }

    } catch (error) {
        console.error('Error in deleteQuestion:', error);
    }
};

/**
 * Show edit question modal
 */
function showEditQuestionModal(html) {
    try {
        // Remove existing modal if it exists
        let existingModal = document.getElementById('editQuestionModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Add the modal HTML to the body
        document.body.insertAdjacentHTML('beforeend', html);

        // Show the modal
        $('#editQuestionModal').modal('show');

        console.log('Edit question modal shown successfully');

    } catch (error) {
        console.error('Error in showEditQuestionModal:', error);
        alert('Error showing edit form: ' + error.message);
    }
}

// Form validation for inline add question form
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up form validation');
    console.log('Quiz ID:', '{{ $quiz->id }}');
    console.log('Current URL:', window.location.href);

    // Handle dropdown functionality with comprehensive fallbacks
    function initializeDropdowns() {
        console.log('Initializing dropdowns...');

        // First, try to detect and handle the Popper.js issue
        var hasPopperError = false;

        // Check if Bootstrap 5 is available but Popper.js is missing
        if (typeof bootstrap !== 'undefined') {
            console.log('Bootstrap 5 detected');
            try {
                // Try to create a dropdown to test if Popper.js works
                var testDropdown = document.querySelector('.dropdown-toggle');
                if (testDropdown) {
                    new bootstrap.Dropdown(testDropdown);
                }
                console.log('Bootstrap 5 dropdowns initialized successfully');
            } catch (error) {
                console.log('Bootstrap 5 Popper.js error detected:', error);
                hasPopperError = true;
            }
        }

        // If there's a Popper error or no Bootstrap, use manual dropdown
        if (hasPopperError || typeof bootstrap === 'undefined') {
            console.log('Using manual dropdown implementation');

            // Remove Bootstrap dropdown attributes to prevent conflicts
            document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
                toggle.removeAttribute('data-bs-toggle');
                toggle.removeAttribute('data-toggle');

                // Add manual click handler
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Close all other dropdowns first
                    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
                        if (menu !== this.nextElementSibling) {
                            menu.style.display = 'none';
                            menu.classList.remove('show');
                        }
                    }.bind(this));

                    // Toggle current dropdown
                    var menu = this.nextElementSibling;
                    if (menu && menu.classList.contains('dropdown-menu')) {
                        var isVisible = menu.style.display === 'block' || menu.classList.contains('show');

                        if (isVisible) {
                            menu.style.display = 'none';
                            menu.classList.remove('show');
                        } else {
                            menu.style.display = 'block';
                            menu.classList.add('show');

                            // Position the dropdown properly
                            var rect = this.getBoundingClientRect();
                            menu.style.position = 'absolute';
                            menu.style.top = (rect.bottom + window.scrollY) + 'px';
                            menu.style.left = rect.left + 'px';
                            menu.style.zIndex = '1050';
                        }
                    }
                });
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
                        menu.style.display = 'none';
                        menu.classList.remove('show');
                    });
                }
            });

            console.log('Manual dropdown handlers added');
        }

        // Test dropdown functionality after a short delay
        setTimeout(function() {
            testDropdownFunctionality();
        }, 1000);
    }

    function testDropdownFunctionality() {
        var dropdown = document.getElementById('addQuestionDropdown');
        var fallback = document.getElementById('fallbackButtons');

        if (!dropdown || !fallback) return;

        // Test if dropdown is working by checking if click handler exists
        var dropdownWorking = true;

        try {
            // Check if the dropdown has any click listeners or Bootstrap functionality
            var hasClickHandler = dropdown.onclick ||
                                dropdown.getAttribute('data-bs-toggle') ||
                                dropdown.getAttribute('data-toggle') ||
                                dropdown._clickHandlerAdded;

            if (!hasClickHandler) {
                dropdownWorking = false;
            }
        } catch (e) {
            console.log('Dropdown test error:', e);
            dropdownWorking = false;
        }

        if (!dropdownWorking) {
            console.log('Dropdown not working, showing fallback buttons');
            // Don't hide the dropdown, just show alternatives
            fallback.classList.remove('d-none');

            // Also show the debug button
            var showAltBtn = document.getElementById('showAlternativeBtn');
            if (showAltBtn) {
                showAltBtn.classList.remove('d-none');
            }
        } else {
            console.log('Dropdown appears to be working');

            // Still show the debug button after 5 seconds in case user has issues
            setTimeout(function() {
                var showAltBtn = document.getElementById('showAlternativeBtn');
                if (showAltBtn) {
                    showAltBtn.classList.remove('d-none');
                }
            }, 5000);
        }
    }

    // Initialize dropdowns
    initializeDropdowns();

    // Global click handler to close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
                menu.style.display = 'none';
                menu.classList.remove('show');
            });
        }
    });

    const inlineForm = document.getElementById('inlineAddQuestionForm');
    if (inlineForm) {
        inlineForm.addEventListener('submit', function(e) {
            try {
                const questionType = document.getElementById('selectedQuestionType').value;
                const questionText = document.getElementById('inline_question').value.trim();

                if (!questionText) {
                    e.preventDefault();
                    alert('Please enter a question.');
                    document.getElementById('inline_question').focus();
                    return;
                }

                if (questionType === 'multiple_choice') {
                    // Validate multiple choice
                    const answers = Array.from(document.querySelectorAll('#inline-multiple-choice-form input[name="answers[]"]'))
                        .map(input => input.value.trim())
                        .filter(value => value !== '');

                    const correctAnswers = document.querySelectorAll('#inline-multiple-choice-form input[name="correct_answers[]"]:checked');

                    if (answers.length < 2) {
                        e.preventDefault();
                        alert('Please provide at least 2 answer options.');
                        return;
                    }

                    if (correctAnswers.length === 0) {
                        e.preventDefault();
                        alert('Please select at least one correct answer.');
                        return;
                    }

                } else if (questionType === 'true_false') {
                    // Validate true/false
                    const selectedAnswer = document.querySelector('#inline-true-false-form input[name="correct_tf"]:checked');

                    if (!selectedAnswer) {
                        e.preventDefault();
                        alert('Please select the correct answer (True or False).');
                        return;
                    }

                    // Create hidden inputs for true/false answers
                    const hiddenInputsContainer = document.createElement('div');
                    hiddenInputsContainer.innerHTML = `
                        <input type="hidden" name="answers[]" value="True">
                        <input type="hidden" name="answers[]" value="False">
                    `;

                    // Set correct answers based on selection
                    if (selectedAnswer.value === 'true') {
                        hiddenInputsContainer.innerHTML += '<input type="hidden" name="correct_answers[]" value="0">';
                    } else {
                        hiddenInputsContainer.innerHTML += '<input type="hidden" name="correct_answers[]" value="1">';
                    }

                    // Append to form
                    this.appendChild(hiddenInputsContainer);
                }

                console.log('Form validation passed for type:', questionType);

            } catch (error) {
                console.error('Error in form validation:', error);
                e.preventDefault();
                alert('An error occurred during form validation. Please try again.');
            }
        });
    }
});

console.log('Quiz script loaded successfully');
</script>
@endpush
