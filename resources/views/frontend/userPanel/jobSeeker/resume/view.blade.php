@extends('frontend.userPanel.jobSeeker.jobSeekerMaster')

@section('title')
    View Resume
@endsection

@section('userContent')
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: black;
            line-height: 1.6;
        }

        .cv-container {
            position: relative;
            width: 210mm;
            height: 297mm;
            background: white;
            margin: auto;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-wrap: nowrap;
            padding: 20px;
        }

        .left-section {
            width: 35%;
            background-color: #f0f7ff;
            padding: 25px;
            box-sizing: border-box;
            border-right: 3px solid #007bff;
            height: 100%;
        }

        .left-section img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #007bff;
            margin: 0 auto 15px;
            display: block;
        }

        .left-section h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            font-weight: bold;
        }

        .left-section p,
        .left-section ul {
            margin: 8px 0;
            font-size: 1rem;
            line-height: 1.5;
        }

        .left-section ul {
            padding-left: 20px;
        }

        .right-section {
            width: 65%;
            padding: 25px;
            box-sizing: border-box;
        }

        .right-section h2 {
            font-size: 1.8rem;
            color: #007bff;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .right-section h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #007bff;
            font-weight: bold;
        }

        .right-section p,
        .right-section ul {
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .section-content {
            margin-top: 20px;
        }

        .section-content>div {
            margin-bottom: 15px;
        }

        .contact-info,
        .education-info,
        .skills-info,
        .languages-info {
            margin-bottom: 25px;
        }

        .work-experience-info,
        .projects-info {
            margin-bottom: 20px;
        }

        .section-footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9rem;
            color: #555;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }

        .copyright {
            position: absolute;
            bottom: 10px;
            right: 20px;
            font-size: 0.65rem;
            color: #777;
        }

        .copyright i {
            color: red;
        }
    </style>

    <!-- PDF Download Button (Removed JS for generating PDF, now handled by route) -->
    {{-- <a href="{{ route('resume.download-pdf', ['id' => $resume->id]) }}" class="btn btn-primary">
        Download as PDF
    </a> --}}

    <div class="cv-container">
        <!-- Left Section -->
        <div class="left-section">
            <img src="{{ $resume->profile_picture }}" alt="Profile Picture">

            <div class="contact-info">
                <h3 class="section-title">Contact</h3>
                <p><strong>Phone:</strong>{{ $resume->phone }}</p>
                <p><strong>Email:</strong>{{ $resume->email }}</p>
                <p><strong>Address:</strong>{{ $resume->address }}</p>
                @if ($resume->website)
                    <p><strong>Website:</strong>{{ $resume->website }}</p>
                @endif
            </div>

            <div class="education-info">
                <h3 class="section-title">Education</h3>
                <ul>
                    @php
                        $education = json_decode($resume->education, true);
                    @endphp
                    @foreach ($education['degree'] as $index => $degree)
                        <li>
                            <strong>{{ $degree }}</strong> - {{ $education['institute'][$index] }}
                            ({{ date('Y', strtotime($education['start'][$index])) }} -
                            {{ $education['end'][$index] ? date('Y', strtotime($education['end'][$index])) : 'Present' }})
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="skills-info">
                <h3 class="section-title">Skills</h3>
                <ul>
                    @php
                        $skills = json_decode($resume->skills, true);
                    @endphp
                    @foreach ($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="languages-info">
                <h3 class="section-title">Languages</h3>
                <ul>
                    @php
                        $languages = json_decode($resume->languages, true);
                    @endphp
                    @foreach ($languages['language'] as $index => $language)
                        <li>{{ $language }} ({{ $languages['fluency'][$index] }})</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Right Section -->
        <div class="right-section">
            <h2>Profile</h2>
            <p>{{ $resume->profile }}</p>

            <div class="work-experience-info">
                <h3>Work Experience</h3>
                @php
                    $work_experience = json_decode($resume->work_experience, true);
                @endphp
                @foreach ($work_experience['position'] as $index => $position)
                    <p>
                        <strong>{{ $position }}</strong> - {{ $work_experience['company'][$index] }}
                        ({{ date('Y', strtotime($work_experience['work_start'][$index])) }} -
                        {{ $work_experience['work_end'][$index] ? date('Y', strtotime($work_experience['work_end'][$index])) : 'Present' }})
                    </p>
                    <ul>
                        <li>{{ $work_experience['job_point_1'][$index] }}</li>
                        <li>{{ $work_experience['job_point_2'][$index] }}</li>
                        <li>{{ $work_experience['job_point_3'][$index] }}</li>
                    </ul>
                @endforeach
            </div>

            <div class="projects-info">
                <h3>Projects</h3>
                <ul>
                    @php
                        $projects = json_decode($resume->project, true);
                    @endphp
                    @foreach ($projects['name'] as $index => $name)
                        <li>
                            <strong>{{ $name }}:</strong> {{ $projects['description'][$index] }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="section-footer">
                <div class="copyright">
                    <p>&copy; {{ date('Y') }} Made with <i class="la la-heart"></i> by Iskool-web</p>
                </div>
            </div>
        </div>
    </div>
@endsection
