<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #9144ff;
            --primary-light: rgba(145, 68, 255, 0.1);
            --primary-dark: #7c3aed;
        }

        body {
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
        }

        .verification-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .header-section {
            text-align: center;
            margin-bottom: 3rem;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            box-shadow: 0 8px 25px rgba(145, 68, 255, 0.3);
        }

        .page-title {
            color: #2d3748;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--primary-color);
            font-size: 1.1rem;
            font-weight: 500;
        }

        .search-section {
            margin-bottom: 2rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            flex: 1;
        }

        .form-label {
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(145, 68, 255, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        }

        .verification-result {
            margin-top: 2rem;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .certificate-details {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-top: 1.5rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #4a5568;
        }

        .detail-value {
            color: #2d3748;
            font-weight: 500;
        }

        .student-name {
            color: var(--primary-color);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .course-title {
            color: #2d3748;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .verification-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .download-section {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }

        .btn-download {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-download:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(145, 68, 255, 0.4);
        }

        .loading {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .spinner-border {
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }
            
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="verification-container">
        <div class="glass-card">
            <div class="header-section">
                <div class="logo">
                    <i class="fas fa-certificate"></i>
                </div>
                <h1 class="page-title">Certificate Verification</h1>
                <p class="page-subtitle">Verify the authenticity of your certificate</p>
            </div>

            <div class="search-section">
                <form id="verificationForm" class="search-form">
                    @csrf
                    <div class="form-group">
                        <label for="certificate_id" class="form-label">Certificate ID</label>
                        <input type="text" 
                               class="form-control" 
                               id="certificate_id" 
                               name="certificate_id" 
                               placeholder="Enter certificate ID (e.g., CERT-ABC12345-2024)"
                               value="{{ $certificateId ?? '' }}"
                               required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>
                        Verify Certificate
                    </button>
                </form>
            </div>

            <div class="loading" id="loading">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Verifying certificate...</p>
            </div>

            <div class="verification-result" id="verificationResult">
                @if($verificationResult)
                    @if($verificationResult['status'] === 'valid')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ $verificationResult['message'] }}
                        </div>

                        @if($certificate)
                            <div class="certificate-details">
                                <div class="detail-row">
                                    <span class="detail-label">Certificate ID:</span>
                                    <span class="detail-value">{{ $certificate->certificate_id }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Student Name:</span>
                                    <span class="detail-value student-name">{{ $certificate->student->name }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Course Title:</span>
                                    <span class="detail-value course-title">{{ $certificate->course->title }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Issue Date:</span>
                                    <span class="detail-value">{{ $certificate->issued_at->format('F j, Y') }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Instructor:</span>
                                    <span class="detail-value">{{ $certificate->instructor->name ?? 'Course Instructor' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Status:</span>
                                    <span class="verification-badge">
                                        <i class="fas fa-shield-check"></i>
                                        Verified & Authentic
                                    </span>
                                </div>
                            </div>

                            <div class="download-section">
                                <a href="{{ route('certificate.download', $certificate->certificate_id) }}" 
                                   class="btn-download">
                                    <i class="fas fa-download"></i>
                                    Download Certificate
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ $verificationResult['message'] }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('verificationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const certificateId = document.getElementById('certificate_id').value.trim();
            if (!certificateId) {
                alert('Please enter a certificate ID');
                return;
            }

            // Show loading
            document.getElementById('loading').style.display = 'block';
            document.getElementById('verificationResult').innerHTML = '';

            // Make AJAX request
            fetch('{{ route("certificate.verify.ajax") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    certificate_id: certificateId
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('loading').style.display = 'none';
                displayVerificationResult(data);
            })
            .catch(error => {
                document.getElementById('loading').style.display = 'none';
                console.error('Error:', error);
                document.getElementById('verificationResult').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        An error occurred while verifying the certificate. Please try again.
                    </div>
                `;
            });
        });

        function displayVerificationResult(data) {
            const resultDiv = document.getElementById('verificationResult');
            
            if (data.status === 'valid') {
                const certificate = data.certificate;
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        ${data.message}
                    </div>
                    <div class="certificate-details">
                        <div class="detail-row">
                            <span class="detail-label">Certificate ID:</span>
                            <span class="detail-value">${certificate.certificate_id}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Student Name:</span>
                            <span class="detail-value student-name">${certificate.student.name}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Course Title:</span>
                            <span class="detail-value course-title">${certificate.course.title}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Issue Date:</span>
                            <span class="detail-value">${new Date(certificate.issued_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Instructor:</span>
                            <span class="detail-value">${certificate.instructor?.name || 'Course Instructor'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="verification-badge">
                                <i class="fas fa-shield-check"></i>
                                Verified & Authentic
                            </span>
                        </div>
                    </div>
                    <div class="download-section">
                        <a href="/certificate/download/${certificate.certificate_id}" class="btn-download">
                            <i class="fas fa-download"></i>
                            Download Certificate
                        </a>
                    </div>
                `;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ${data.message}
                    </div>
                `;
            }
        }
    </script>
</body>
</html>
