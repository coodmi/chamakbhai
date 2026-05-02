@extends('frontend.userPanel.jobSeeker.jobSeekerMaster')

@section('title')
    Job Seeker Find Jobs
@endsection

@section('userContent')
    <style>
        .job-listings {
            margin-top: 20px;
        }

        .search-box {
            margin-bottom: 20px;
        }

        .search-box input {
            padding: 10px;
            width: 70%;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        .job-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .job-item {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            background-color: #f9f9f9;
            transition: transform 0.3s ease;
        }

        .job-item:hover {
            transform: translateY(-5px);
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

        .btn-apply {
            background-color: #28a745;
        }

        .btn-details {
            background-color: #2d84d4;
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            display: none;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 50%;
            max-height: 90%;
            overflow-y: auto;
        }

        .close-modal {
            float: right;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .btn-submit {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .result-modal {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 50%;
            max-height: 90%;
            overflow-y: auto;
        }

        .btn-close {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .correct-answer {
            color: green;
        }

        .incorrect-answer {
            color: red;
        }

        .apply-button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            display: none;
        }

        .not-eligible {
            color: red;
            font-weight: bold;
        }

        .eligible {
            color: green;
            font-weight: bold;
        }
    </style>

    <div class="job-listings">
        <h2 class="title">Find Jobs</h2>

        <div class="search-box">
            <input type="text" id="jobSearch" placeholder="Search for jobs..." />
        </div>

        <div class="job-list" id="jobList">
            @foreach ($jobs as $job)
                <div class="job-item">
                    <h3>{{ $job->title }}</h3>
                    <p><strong>Location:</strong> {{ $job->location }}</p>
                    <p><strong>Experience:</strong> {{ $job->experience }}</p>
                    <a href="{{ route('jobSeeker.job.details', $job) }}" class="btn btn-details">Details</a>
                    <a href="javascript:void(0)" class="btn btn-apply" data-id="{{ $job->id }}">Apply Now</a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="modal" id="questionModal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <h3>Job Application Questions</h3>
            <form id="questionForm">
                <div id="questionContainer"></div>
                <button type="submit" class="btn btn-submit">Submit Answers</button>
            </form>
        </div>
    </div>

    <div class="modal" id="resultModal">
        <div class="result-modal">
            <h3>Results</h3>
            <div id="resultContent"></div>
            <button class="btn-close" id="closeResultModal">Done</button>
            <div id="eligibilityMessage"></div>
            <button class="apply-button" id="applyButton">Apply Job</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('questionModal');
            const resultModal = document.getElementById('resultModal');
            const closeModal = document.getElementById('closeModal');
            const questionContainer = document.getElementById('questionContainer');
            const resultContent = document.getElementById('resultContent');
            const eligibilityMessage = document.getElementById('eligibilityMessage');
            const questionForm = document.getElementById('questionForm');
            const closeResultModal = document.getElementById('closeResultModal');
            const applyButton = document.getElementById('applyButton');
            let currentJobId = null; // Store current job ID
            let isEligible = false; // Store eligibility status

            document.querySelectorAll('.btn-apply').forEach(button => {
                button.addEventListener('click', function() {
                    currentJobId = this.getAttribute('data-id'); // Store the job ID
                    fetch(`/jobs/${currentJobId}/questions`)
                        .then(response => response.json())
                        .then(data => {
                            questionContainer.innerHTML = '';
                            if (data.questions.length > 0) {
                                data.questions.forEach((question) => {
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
                questionContainer.querySelectorAll('.question-item').forEach((item) => {
                    const questionId = item.querySelector('input').name.split('[')[1].split(']')[0];
                    const userAnswer = answers.get(`answers[${questionId}]`) || '';
                    const correctAnswer = item.querySelector(`#correct_${questionId}`).value;

                    totalMarks++;
                    const isCorrect = userAnswer.trim().toLowerCase() === correctAnswer.trim()
                        .toLowerCase();

                    if (isCorrect) {
                        obtainedMarks++;
                        resultContent.innerHTML += `
                    <li class="correct-answer"><strong>Q:</strong> ${item.querySelector('label').textContent} <br><strong>Your Answer:</strong> ${userAnswer}</li>
                `;
                    } else {
                        resultContent.innerHTML += `
                    <li class="incorrect-answer"><strong>Q:</strong> ${item.querySelector('label').textContent} <br><strong>Your Answer:</strong> ${userAnswer} <br><strong>Correct Answer:</strong> ${correctAnswer}</li>
                `;
                    }
                });

                const percentage = ((obtainedMarks / totalMarks) * 100).toFixed(2);
                resultContent.innerHTML += `</ul><p><strong>Total Marks:</strong> ${totalMarks}</p>`;
                resultContent.innerHTML += `<p><strong>Obtained Marks:</strong> ${obtainedMarks}</p>`;
                resultContent.innerHTML += `<p><strong>Percentage:</strong> ${percentage}%</p>`;

                // Determine eligibility
                if (percentage >= 80) {
                    eligibilityMessage.innerHTML = '<p class="eligible">Job is applied</p>';
                    isEligible = true; // Mark as eligible
                } else {
                    eligibilityMessage.innerHTML =
                        '<p class="not-eligible">You are not eligible to apply for this job.</p>';
                    isEligible = false; // Mark as not eligible
                }

                modal.style.display = 'none';
                resultModal.style.display = 'flex';
            });

            closeResultModal.addEventListener('click', function() {
                resultModal.style.display = 'none';

                // Redirect after the modal is closed
                if (isEligible) {
                    // Redirect to apply job route
                    window.location.href = `/job-seeker-apply-job/${currentJobId}`;
                } else {
                    // Redirect to apply fail route
                    window.location.href = `/job-seeker-apply-fail-job/${currentJobId}`;
                }
            });
        });
    </script>
@endsection
