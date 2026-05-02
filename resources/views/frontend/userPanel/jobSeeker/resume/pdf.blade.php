<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: black;
            line-height: 1.4;
            font-size: 9px;
            /* Reduced font size */
        }

        .container {
            display: flex;
            width: 100%;
            height: auto;
            flex-wrap: nowrap;
            padding: 0;
        }

        .left-section,
        .right-section {
            page-break-inside: avoid;
        }

        /* Left Section Styles */
        .left-section {
            width: 35%;
            background-color: #f0f7ff;
            padding: 8px;
            /* Reduced padding */
            box-sizing: border-box;
            border-right: 2px solid #007bff;
        }

        /* Right Section Styles */
        .right-section {
            width: 65%;
            padding: 8px;
            /* Reduced padding */
            box-sizing: border-box;
        }

        img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #007bff;
            display: block;
            margin-bottom: 10px;
        }

        h2,
        h3 {
            color: #007bff;
            font-weight: bold;
            font-size: 1rem;
            /* Adjusted font size */
            margin-bottom: 6px;
        }

        h3 {
            border-bottom: 1px solid #007bff;
        }

        ul {
            padding-left: 15px;
            margin: 3px 0;
            font-size: 0.8rem;
            /* Reduced font size */
        }

        .job,
        .project {
            margin-bottom: 10px;
        }

        .right-section p,
        .left-section p {
            margin: 3px 0;
            font-size: 0.8rem;
            /* Reduced font size */
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.7rem;
            /* Reduced font size */
            color: #555;
            padding-top: 8px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Left Section -->
        <div class="left-section">
            <img src="{{ $resume->profile_picture }}" alt="Profile Picture">
            <div>
                <h3>Contact</h3>
                <p><strong>Phone:</strong> {{ $resume->phone }}</p>
                <p><strong>Email:</strong> {{ $resume->email }}</p>
                <p><strong>Address:</strong> {{ $resume->address }}</p>
                @if ($resume->website)
                    <p><strong>Website:</strong> {{ $resume->website }}</p>
                @endif
            </div>
            <div>
                <h3>Education</h3>
                <ul>
                    @php
                        $education = json_decode($resume->education, true);
                    @endphp
                    @foreach ($education['degree'] as $index => $degree)
                        <li><strong>{{ $degree }}</strong> - {{ $education['institute'][$index] }}
                            ({{ date('Y', strtotime($education['start'][$index])) }} -
                            {{ $education['end'][$index] ? date('Y', strtotime($education['end'][$index])) : 'Present' }})
                        </li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3>Skills</h3>
                <ul>
                    @php
                        $skills = json_decode($resume->skills, true);
                    @endphp
                    @foreach ($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3>Languages</h3>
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

            <div>
                <h3>Work Experience</h3>
                @php
                    $work_experience = json_decode($resume->work_experience, true);
                @endphp
                @foreach ($work_experience['position'] as $index => $position)
                    <div class="job">
                        <p><strong>{{ $position }}</strong> - {{ $work_experience['company'][$index] }}
                            ({{ date('Y', strtotime($work_experience['work_start'][$index])) }} -
                            {{ $work_experience['work_end'][$index] ? date('Y', strtotime($work_experience['work_end'][$index])) : 'Present' }})
                        </p>
                        <ul>
                            <li>{{ $work_experience['job_point_1'][$index] }}</li>
                            <li>{{ $work_experience['job_point_2'][$index] }}</li>
                            <li>{{ $work_experience['job_point_3'][$index] }}</li>
                        </ul>
                    </div>
                @endforeach
            </div>

            <div>
                <h3>Projects</h3>
                <ul>
                    @php
                        $projects = json_decode($resume->project, true);
                    @endphp
                    @foreach ($projects['name'] as $index => $name)
                        <li class="project"><strong>{{ $name }}:</strong>
                            {{ $projects['description'][$index] }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="footer">
                <p>&copy; {{ date('Y') }} Made with <i style="color: red;">♥</i> by Iskool-web</p>
            </div>
        </div>
    </div>
</body>

</html>
