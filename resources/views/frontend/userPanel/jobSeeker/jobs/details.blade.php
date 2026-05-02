@extends('frontend.userPanel.jobSeeker.jobSeekerMaster')

@section('title')
    Job Details - {{ $job->title }}
@endsection

@section('userContent')
    <style>
        /* Job details container styling */
        .job-details-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .job-title {
            font-size: 2.8rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .job-info {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .job-info div {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .job-info strong {
            color: #3498db;
            font-size: 1.2rem;
        }

        .job-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 30px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .apply-btn {
            background-color: #3498db;
            color: white;
            padding: 15px 25px;
            font-weight: bold;
            border-radius: 30px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            margin-top: 30px;
            transition: background-color 0.3s ease;
            display: block;
            width: 100%;
        }

        .apply-btn:hover {
            background-color: #2980b9;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            width: 60%;
            max-width: 800px;
            overflow-y: auto;
        }

        .modal-content h3 {
            margin-top: 0;
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 2rem;
            cursor: pointer;
        }

        /* Result Modal Styles */
        .result-modal {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            width: 60%;
            max-width: 800px;
            overflow-y: auto;
        }

        .result-modal ul {
            list-style-type: none;
            padding: 0;
        }

        .btn-close {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
        }

        .btn-close:hover {
            background-color: #2980b9;
        }
    </style>

    <div class="job-details-container">
        <h2 class="job-title">{{ $job->title }}</h2>

        <div class="job-info">
            <div><strong>Location:</strong>
                <p>{{ $job->location }}</p>
            </div>
            <div><strong>Experience Required:</strong>
                <p>{{ $job->experience }}</p>
            </div>
            <div><strong>Salary:</strong>
                <p>{{ $job->salary->salary_range ?? 'Negotiable' }}</p>
            </div>
            <div><strong>Department:</strong>
                <p>{{ $job->department->title ?? 'N/A' }}</p>
            </div>
            <div><strong>Role:</strong>
                <p>{{ $job->role->title ?? 'N/A' }}</p>
            </div>
            <div><strong>Company:</strong>
                <p>{{ $job->company->title ?? 'N/A' }}</p>
            </div>
            <div class="job-logo">
                <strong>Company Logo:</strong>
                <p>
                    @if ($job->logo)
                        <img style="height: 50px; width: 50px" src="{{ asset($job->logo) }}"
                            alt="{{ $job->company->name }} logo">
                    @else
                        <p>No logo available</p>
                    @endif
                </p>
            </div>
        </div>

        <div class="job-description">
            <h4>Job Description:</h4>
            <p>{{ $job->job_descriptions }}</p>
        </div>

        <div class="job-description">
            <h4>Additional Information:</h4>
            <p>{{ $job->descriptions }}</p>
        </div>

        @if ($applied)
            @if ($isEligible == 0)
                <p class="text-danger font-weight-bold">You are not eligible for the job!</p>
            @else
                <p class="text-success font-weight-bold">You have already applied for this job!</p>
            @endif
        @else
            <a href="javascript:void(0)" id="applyNow" class="apply-btn">Apply Now</a>
        @endif
    </div>

    <!-- Modal for answering questions -->
    <div class="modal" id="questionModal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <h3>Job Application Questions</h3>
            <form id="questionForm">
                <div id="questionContainer"></div>
                <button type="submit" class="apply-btn">Submit Answers</button>
            </form>
        </div>
    </div>

    <!-- Result Modal -->
    <div class="modal" id="resultModal">
        <div class="result-modal">
            <h3>Results</h3>
            <div id="resultContent"></div>
            <button class="btn-close" id="closeResultModal">Done</button>
            <div id="eligibilityMessage"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const applyButton = document.getElementById('applyNow');
            const modal = document.getElementById('questionModal');
            const resultModal = document.getElementById('resultModal');
            const closeModal = document.getElementById('closeModal');
            const questionContainer = document.getElementById('questionContainer');
            const resultContent = document.getElementById('resultContent');
            const eligibilityMessage = document.getElementById('eligibilityMessage');
            const questionForm = document.getElementById('questionForm');
            const closeResultModal = document.getElementById('closeResultModal');
            let currentJobId = "{{ $job->id }}"; // Current Job ID

            applyButton.addEventListener('click', function() {
                fetch(`/jobs/${currentJobId}/questions`)
                    .then(response => response.json())
                    .then(data => {
                        questionContainer.innerHTML = '';
                        if (data.questions.length > 0) {
                            data.questions.forEach(question => {
                                questionContainer.innerHTML += `
                                    <div class="question-item">
                                        <label for="answer_${question.id}">${question.question}</label>
                                        <input type="text" id="answer_${question.id}" name="answers[${question.id}]" class="form-control" required>
                                        <input type="hidden" id="correct_${question.id}" value="${question.answer}">
                                    </div>
                                `;
                            });
                            modal.style.display = 'flex';
                        } else {
                            window.location.href = `/job-seeker-apply-job/${currentJobId}`;
                        }
                    });
            });

            closeModal.addEventListener('click', function() {
                modal.style.display = 'none';
            });

            questionForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let totalMarks = 0;
                let obtainedMarks = 0;
                const answers = new FormData(questionForm);

                resultContent.innerHTML = '<ul>';
                questionContainer.querySelectorAll('.question-item').forEach(item => {
                    const questionId = item.querySelector('input').name.split('[')[1].split(']')[0];
                    const userAnswer = answers.get(`answers[${questionId}]`) || '';
                    const correctAnswer = item.querySelector(`#correct_${questionId}`).value;

                    totalMarks++;
                    const isCorrect = userAnswer.trim().toLowerCase() === correctAnswer.trim()
                        .toLowerCase();

                    if (isCorrect) {
                        obtainedMarks++;
                        resultContent.innerHTML +=
                            `<li style="color: green;">Correct: ${userAnswer}</li>`;
                    } else {
                        resultContent.innerHTML +=
                            `<li style="color: red;">Incorrect: ${userAnswer}</li>`;
                    }
                });

                resultContent.innerHTML += '</ul>';

                const percentage = (obtainedMarks / totalMarks) * 100;
                eligibilityMessage.innerHTML = `You scored: ${percentage}%`;

                if (percentage >= 80) {
                    eligibilityMessage.innerHTML +=
                        `<p style="color: green;">You are eligible to apply for this job!</p>`;
                } else {
                    eligibilityMessage.innerHTML +=
                        `<p style="color: red;">You are not eligible to apply for this job.</p>`;
                }

                resultModal.style.display = 'flex';
            });

            closeResultModal.addEventListener('click', function() {
                resultModal.style.display = 'none';
                window.location.href = `/job-seeker-apply-job/${currentJobId}`;
            });
        });
    </script>
@endsection
