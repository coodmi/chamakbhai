<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Course;
use App\Models\Certificate;
use App\Models\Trainer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class CertificateGenerationService
{
    protected $completionService;

    public function __construct(CertificateCompletionService $completionService)
    {
        $this->completionService = $completionService;
    }

    /**
     * Generate certificate automatically if student meets all criteria
     */
    public function generateCertificateIfEligible(Student $student, Course $course): ?Certificate
    {
        // Check if student is eligible
        if (!$this->completionService->isEligibleForCertificate($student, $course)) {
            return null;
        }

        // Check if certificate already exists
        $existingCertificate = Certificate::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingCertificate) {
            return $existingCertificate;
        }

        return $this->generateCertificate($student, $course, 'auto');
    }

    /**
     * Generate certificate manually (admin override)
     */
    public function generateCertificateManually(Student $student, Course $course, ?Trainer $instructor = null): Certificate
    {
        // Check if certificate already exists
        $existingCertificate = Certificate::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingCertificate) {
            // Update existing certificate to manual generation
            $existingCertificate->update([
                'generation_type' => 'manual',
                'instructor_id' => $instructor?->id,
                'issued_at' => now()
            ]);
            
            // Regenerate PDF and QR code
            $this->generateCertificatePdf($existingCertificate);
            
            return $existingCertificate;
        }

        return $this->generateCertificate($student, $course, 'manual', $instructor);
    }

    /**
     * Generate certificate with specified type
     */
    protected function generateCertificate(Student $student, Course $course, string $type, ?Trainer $instructor = null): Certificate
    {
        try {
            // Validate inputs
            if (!$student || !$course) {
                throw new \Exception('Student and course are required for certificate generation');
            }

            // Validate student data integrity
            if (empty($student->name)) {
                throw new \Exception('Student name is required for certificate generation');
            }

            if (empty($student->email)) {
                throw new \Exception('Student email is required for certificate generation');
            }

            // Validate course data integrity
            if (empty($course->title)) {
                throw new \Exception('Course title is required for certificate generation');
            }

            // Ensure student and course exist in database
            $studentExists = Student::where('id', $student->id)->exists();
            $courseExists = Course::where('id', $course->id)->exists();

            if (!$studentExists) {
                throw new \Exception('Student does not exist in database');
            }

            if (!$courseExists) {
                throw new \Exception('Course does not exist in database');
            }

            // Get completion criteria
            $completionCriteria = $this->completionService->getCompletionCriteria($student, $course);

            // Get course instructor if not provided
            if (!$instructor) {
                $instructor = $this->getCourseInstructor($course);
            }

            // Ensure we have a valid issued_at date
            $issuedAt = now();

            // Create certificate record
            $certificate = Certificate::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'generation_type' => $type,
                'completion_criteria' => $completionCriteria,
                'instructor_id' => $instructor?->id,
                'template_version' => '1.0',
                'issued_at' => $issuedAt,
                'is_verified' => true,
                'image' => '' // Will be updated after PDF generation
            ]);

            // Generate QR code data
            $qrCodeData = $this->generateQrCodeData($certificate);
            $certificate->update(['qr_code_data' => $qrCodeData]);

            // Generate PDF certificate using DomPDF
            $this->generateCertificatePdf($certificate);

            Log::info('Certificate generated successfully', [
                'certificate_id' => $certificate->certificate_id,
                'student_id' => $student->id,
                'course_id' => $course->id,
                'type' => $type
            ]);

            return $certificate;

        } catch (\Exception $e) {
            Log::error('Certificate generation failed', [
                'student_id' => $student->id,
                'course_id' => $course->id,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Generate QR code data for certificate verification
     */
    protected function generateQrCodeData(Certificate $certificate): string
    {
        $verificationUrl = route('certificate.verify', $certificate->certificate_id);
        return $verificationUrl;
    }

    /**
     * Generate PDF certificate
     */
    public function generateCertificatePdf(Certificate $certificate): void
    {
        try {
            // Ensure certificate has required relationships loaded
            $certificate->load(['student', 'course', 'instructor']);

            // Validate required data
            if (!$certificate->student) {
                throw new \Exception('Certificate student not found');
            }
            if (!$certificate->course) {
                throw new \Exception('Certificate course not found');
            }

            // Validate student data integrity
            if (empty($certificate->student->name)) {
                throw new \Exception('Student name is missing');
            }

            // Validate course data integrity
            if (empty($certificate->course->title)) {
                throw new \Exception('Course title is missing');
            }

            // Generate QR code data if not exists
            $qrCodeData = $certificate->qr_code_data ?? route('certificate.verify', $certificate->certificate_id);

            // Prepare data for certificate template
            $data = [
                'certificate' => $certificate,
                'student' => $certificate->student,
                'course' => $certificate->course,
                'instructor' => $certificate->instructor ?? (object)['name' => 'Course Instructor', 'designation' => 'Lead Instructor'],
                'qr_code_svg' => $this->generateQrCodeSvg($qrCodeData),
                'issued_date' => $certificate->issued_at ? $certificate->issued_at->format('F j, Y') : 'Not specified',
                'completion_date' => $certificate->completion_criteria['completion_date'] ?? ($certificate->issued_at ? $certificate->issued_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'))
            ];

            // Ensure certificates directory exists
            $certificatesDir = 'certificates';
            if (!Storage::disk('public')->exists($certificatesDir)) {
                Storage::disk('public')->makeDirectory($certificatesDir);
            }

            // Generate PDF (suppress warnings for deprecated packages)
            $originalErrorReporting = error_reporting();
            error_reporting(E_ERROR | E_PARSE);

            $pdf = Pdf::loadView('certificates.template', $data)
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'dpi' => 150,
                    'defaultFont' => 'sans-serif',
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true
                ]);

            error_reporting($originalErrorReporting);

            // Save PDF to storage
            $fileName = 'certificate_' . $certificate->certificate_id . '.pdf';
            $filePath = $certificatesDir . '/' . $fileName;

            Log::info('Attempting to save PDF', [
                'certificate_id' => $certificate->certificate_id,
                'file_path' => $filePath,
                'storage_path' => storage_path('app/public/' . $filePath)
            ]);

            $pdfContent = $pdf->output();
            $saveResult = Storage::disk('public')->put($filePath, $pdfContent);

            Log::info('PDF save result', [
                'certificate_id' => $certificate->certificate_id,
                'save_result' => $saveResult,
                'file_exists' => Storage::disk('public')->exists($filePath)
            ]);

            // Verify file was created
            if (!Storage::disk('public')->exists($filePath)) {
                throw new \Exception('Failed to save PDF file to storage: ' . storage_path('app/public/' . $filePath));
            }

            // Update certificate with PDF path
            $certificate->update([
                'pdf_path' => $filePath,
                'image' => asset('storage/' . $filePath) // Keep backward compatibility
            ]);

            Log::info('PDF generated successfully', [
                'certificate_id' => $certificate->certificate_id,
                'file_path' => $filePath,
                'file_size' => Storage::disk('public')->size($filePath)
            ]);

        } catch (\Exception $e) {
            Log::error('PDF generation failed', [
                'certificate_id' => $certificate->certificate_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }



    /**
     * Generate QR code SVG
     */
    protected function generateQrCodeSvg(string $data): string
    {
        return QrCode::size(120)
            ->format('svg')
            ->generate($data);
    }

    /**
     * Regenerate certificate PDF
     */
    public function regenerateCertificatePdf(Certificate $certificate): void
    {
        try {
            // Delete existing PDF if it exists
            if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
                Storage::disk('public')->delete($certificate->pdf_path);
            }

            // Generate new PDF using DomPDF
            $this->generateCertificatePdf($certificate);

            Log::info('Certificate PDF regenerated successfully', [
                'certificate_id' => $certificate->certificate_id,
                'new_pdf_path' => $certificate->pdf_path
            ]);

        } catch (\Exception $e) {
            Log::error('Certificate PDF regeneration failed', [
                'certificate_id' => $certificate->certificate_id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Get course instructor
     */
    protected function getCourseInstructor(Course $course): ?Trainer
    {
        // Try to get course trainer from course_trainers table
        $courseTrainer = $course->trainers()->with('trainer')->first();

        if ($courseTrainer && $courseTrainer->trainer) {
            return $courseTrainer->trainer;
        }

        // Try to get any trainer directly from trainers table
        $trainer = Trainer::where('is_active', true)->first();

        if (!$trainer) {
            // If no active trainer found, get any trainer
            $trainer = Trainer::first();
        }

        return $trainer;
    }



    /**
     * Download certificate PDF
     */
    public function downloadCertificatePdf(Certificate $certificate): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        try {
            // Ensure certificate has required relationships loaded
            $certificate->load(['student', 'course']);

            // Validate required data
            if (!$certificate->student) {
                throw new \Exception('Certificate student not found');
            }
            if (!$certificate->course) {
                throw new \Exception('Certificate course not found');
            }

            // Check if PDF exists, if not regenerate it
            if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
                Log::info('PDF not found, regenerating', [
                    'certificate_id' => $certificate->certificate_id,
                    'pdf_path' => $certificate->pdf_path
                ]);
                $this->generateCertificatePdf($certificate);
                $certificate->refresh(); // Reload the certificate to get updated pdf_path
            }

            // Verify PDF file exists after generation
            if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
                throw new \Exception('PDF file could not be generated or found');
            }

            $fullPath = storage_path('app/public/' . $certificate->pdf_path);

            // Verify the physical file exists
            if (!file_exists($fullPath)) {
                throw new \Exception('PDF file does not exist at path: ' . $fullPath);
            }

            // Clean filename for download
            $studentName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $certificate->student->name);
            $courseTitle = preg_replace('/[^a-zA-Z0-9_-]/', '_', $certificate->course->title);
            $fileName = 'Certificate_' . $studentName . '_' . $courseTitle . '.pdf';

            Log::info('Certificate download initiated', [
                'certificate_id' => $certificate->certificate_id,
                'file_path' => $certificate->pdf_path,
                'download_name' => $fileName
            ]);

            return response()->download($fullPath, $fileName);

        } catch (\Exception $e) {
            Log::error('Certificate download failed', [
                'certificate_id' => $certificate->certificate_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Get certificate statistics
     */
    public function getCertificateStatistics(): array
    {
        return [
            'total_certificates' => Certificate::count(),
            'auto_generated' => Certificate::autoGenerated()->count(),
            'manually_generated' => Certificate::manuallyGenerated()->count(),
            'certificates_this_month' => Certificate::whereMonth('issued_at', now()->month)
                ->whereYear('issued_at', now()->year)
                ->count(),
            'certificates_this_year' => Certificate::whereYear('issued_at', now()->year)->count(),
            'verified_certificates' => Certificate::verified()->count(),
            'certificates_by_course' => Certificate::selectRaw('course_id, COUNT(*) as count')
                ->with('course:id,title')
                ->groupBy('course_id')
                ->orderByDesc('count')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'course_title' => $item->course->title ?? 'Unknown Course',
                        'count' => $item->count
                    ];
                })
        ];
    }

    /**
     * Bulk generate certificates for eligible students
     */
    public function bulkGenerateCertificates(Course $course): array
    {
        $results = [
            'generated' => 0,
            'skipped' => 0,
            'errors' => []
        ];

        // Get all students enrolled in the course
        $enrolledStudents = $course->studentCourses()->with('student')->get();

        foreach ($enrolledStudents as $enrollment) {
            try {
                $certificate = $this->generateCertificateIfEligible($enrollment->student, $course);
                
                if ($certificate) {
                    $results['generated']++;
                } else {
                    $results['skipped']++;
                }
            } catch (\Exception $e) {
                $results['errors'][] = [
                    'student_id' => $enrollment->student->id,
                    'student_name' => $enrollment->student->name,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }
}
