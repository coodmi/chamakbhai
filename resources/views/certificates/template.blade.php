<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate of Completion</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Crimson+Text:wght@400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 297mm;
            height: 210mm;
            background: #f5f5f5;
            font-family: 'Crimson Text', serif;
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        .certificate {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #8B5CF6 0%, #A855F7 30%, #9333EA 70%, #7C3AED 100%);
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            border: 3px solid #6D28D9;
        }

        .certificate::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.1) 2px, transparent 2px),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 2px, transparent 2px),
                radial-gradient(circle at 40% 60%, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 50px 50px, 60px 60px, 30px 30px;
            z-index: 1;
        }

        .certificate::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
            width: 800px;
            height: 800px;
            background: linear-gradient(45deg, transparent 49%, rgba(255,255,255,0.02) 50%, transparent 51%);
            z-index: 1;
        }

        .certificate-content {
            background: 
                radial-gradient(circle at 10% 10%, rgba(139, 92, 246, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 90% 90%, rgba(139, 92, 246, 0.03) 0%, transparent 50%),
                linear-gradient(45deg, rgba(255,255,255,0.02) 25%, transparent 25%),
                white;
            background-size: 200px 200px, 200px 200px, 20px 20px, auto;
            margin: 8px;
            height: calc(100% - 16px);
            position: relative;
            overflow: hidden;
            z-index: 2;
        }

        .certificate-content::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            border: 2px solid rgba(139, 92, 246, 0.1);
            border-radius: 10px;
            z-index: 1;
        }

        .certificate-content::after {
            content: '';
            position: absolute;
            top: 25px;
            left: 25px;
            right: 25px;
            bottom: 25px;
            border: 1px solid rgba(139, 92, 246, 0.05);
            border-radius: 8px;
            z-index: 1;
        }

        .corner-top-left,
        .corner-bottom-right {
            position: absolute;
            width: 60px;
            height: 60px;
            z-index: 5;
        }

        .corner-top-left {
            top: 30px;
            left: 30px;
            background: linear-gradient(135deg, #8B5CF6, #A855F7);
            border-radius: 50% 0;
        }

        .corner-top-left::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            width: 50px;
            height: 50px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50% 0;
        }

        .corner-bottom-right {
            bottom: 30px;
            right: 30px;
            background: linear-gradient(315deg, #8B5CF6, #A855F7);
            border-radius: 0 50%;
        }

        .corner-bottom-right::before {
            content: '';
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 50px;
            height: 50px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 0 50%;
        }

        .company-logo {
            position: absolute;
            top: 25px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .main-content {
            text-align: center;
            padding: 100px 60px 40px;
            z-index: 10;
            position: relative;
        }

        .main-title {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 700;
            color: #2D1B69;
            margin-bottom: 35px;
        }

        .acknowledgment,
        .completion-text,
        .course-description {
            font-size: 16px;
            color: #555;
            font-style: italic;
            margin-bottom: 15px;
        }

        .student-name {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #2D1B69;
            margin-bottom: 25px;
            text-decoration: underline;
            text-decoration-color: #8B5CF6;
            text-underline-offset: 8px;
            text-decoration-thickness: 2px;
        }

        .course-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #2D1B69;
            margin-bottom: 20px;
        }

        .certificate-details {
            display: flex;
            justify-content: center;
            gap: 80px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
            font-weight: 600;
        }

        .detail-item {
            text-align: center;
        }

        .detail-label {
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .detail-value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        .bottom-section {
            position: absolute;
            bottom: 50px;
            right: 95px;
            display: flex;
            justify-content: flex-end;
            align-items: flex-end;
            z-index: 10;
        }

        .signature-section {
            text-align: right;
        }

        .signature-line {
            border-bottom: 2px solid #8B5CF6;
            width: 200px;
            height: 35px;
            margin-bottom: 8px;
            position: relative;
            margin-left: auto;
        }

        .signature {
            position: absolute;
            bottom: 8px;
            right: 0;
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #2D1B69;
            font-style: italic;
        }

        .instructor-info {
            font-size: 12px;
            color: #555;
            font-weight: 600;
            text-align: right;
        }

        .qr-section {
            position: absolute;
            bottom: 80px;
            left: 90px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .qr-code {
            width: 80px;
            height: 80px;
            margin-bottom: 50px;
        }

        .qr-text {
            font-size: 10px;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-family: 'Playfair Display', serif;
            font-size: 120px;
            font-weight: 900;
            color: rgba(139, 92, 246, 0.03);
            z-index: 1;
            pointer-events: none;
        }

        .download-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #8B5CF6;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .download-button:hover {
            background: #7C3AED;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.4);
        }

        @media print {
            .download-button {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    @if(isset($show_download_button) && $show_download_button)
        <a href="{{ route('certificate.download', $certificate->certificate_id) }}" class="download-button">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
            </svg>
            Download PDF
        </a>
    @endif
    <div class="certificate">
        <div class="certificate-content">
            <div class="watermark">CERTIFIED</div>
            <div class="corner-top-left"></div>
            <div class="corner-bottom-right"></div>

            <div class="company-logo">
                <div class="logo-icon">
                    <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="Elitepross Logo">
                </div>
            </div>

            <div class="main-content">
                <h1 class="main-title">Certificate of Completion</h1>
                <p class="acknowledgment">This certificate acknowledges that</p>
                <h2 class="student-name">{{ $certificate->student->name ?? 'Student Name' }}</h2>
                <p class="completion-text">has successfully completed</p>
                <h3 class="course-title">{{ $course->title }}</h3>
                <p class="course-description">
                    This online course was completed through our learning platform with dedication and commitment. 
                    The student has demonstrated mastery of the course content and successfully met all 
                    requirements for completion.
                </p>
                <div class="certificate-details">
                    <div class="detail-item">
                        <div class="detail-label">Issue Date</div>
                        <div class="detail-value">{{ $issued_date }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Certificate ID</div>
                        <div class="detail-value">{{ $certificate->certificate_id }}</div>
                    </div>
                </div>
            </div>

            <!-- QR Code Section - Positioned separately -->
            <div class="qr-section">
                <div class="qr-code">
                    {!! $qr_code_svg !!}
                </div>
                <div class="qr-text">Scan to Verify</div>
            </div>

            <!-- Instructor Section - Bottom Right -->
            <div class="bottom-section">
                <div class="signature-section">
                    <div class="signature-line">
                        <div class="signature">{{ $instructor->name ?? 'Instructor Name' }}</div>
                    </div>
                    <div class="instructor-info">
                        <div>{{ $instructor->name ?? 'Instructor Name' }}</div>
                        <div>{{ $instructor->designation ?? 'Instructor Designation' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
