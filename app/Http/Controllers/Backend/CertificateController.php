<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use App\Models\Trainer;
use App\Services\CertificateGenerationService;
use App\Services\CertificateCompletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CertificateController extends Controller
{
    protected $generationService;
    protected $completionService;

    public function __construct(
        CertificateGenerationService $generationService,
        CertificateCompletionService $completionService
    ) {
        $this->generationService = $generationService;
        $this->completionService = $completionService;
    }

    /**
     * Display certificate dashboard with analytics
     */
    public function index()
    {
        $stats = $this->generationService->getCertificateStatistics();

        $recentCertificates = Certificate::with(['student', 'course', 'instructor'])
            ->orderBy('issued_at', 'desc')
            ->limit(10)
            ->get();

        return view('backend.pages.course.certificate-dashboard', compact('stats', 'recentCertificates'));
    }

    /**
     * Display all certificates with search and filter
     */
    public function courseCertificate(Request $request)
    {
        $query = Certificate::with(['student', 'course', 'instructor']);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('certificate_id', 'like', "%{$search}%")
                  ->orWhereHas('student', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('course', function($cq) use ($search) {
                      $cq->where('title', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('generation_type')) {
            $query->where('generation_type', $request->generation_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('issued_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('issued_at', '<=', $request->date_to);
        }

        $certificates = $query->orderBy('issued_at', 'desc')->paginate(20);
        $courses = Course::orderBy('title')->get();

        return view('backend.pages.course.certificate-list', compact('certificates', 'courses'));
    }

    public function courseCertificateForm()
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();
        $trainers = Trainer::where('is_active', true)->orderBy('name')->get();

        return view('backend.pages.course.certificate', compact('students', 'courses', 'trainers'));
    }

    /**
     * Store manually generated certificate
     */
    public function courseCertificateStore(Request $request)
    {
        $this->validate($request, [
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'nullable|exists:trainers,id'
        ]);

        try {
            $student = Student::findOrFail($request->student_id);
            $course = Course::findOrFail($request->course_id);
            $instructor = $request->instructor_id ? Trainer::findOrFail($request->instructor_id) : null;

            // Check if certificate already exists
            $existingCertificate = Certificate::where('student_id', $student->id)
                ->where('course_id', $course->id)
                ->first();

            if ($existingCertificate) {
                $this->setErrorMessage('Certificate already exists for this student and course.');
                return redirect()->back();
            }

            // Generate certificate manually
            $certificate = $this->generationService->generateCertificateManually($student, $course, $instructor);

            $this->setSuccessMessage('Certificate has been generated successfully.');
            return redirect()->route('admin.course.certificate.list');

        } catch (\Exception $e) {
            Log::error('Manual certificate generation failed', [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'error' => $e->getMessage()
            ]);

            $this->setErrorMessage('Failed to generate certificate. Please try again.');
            return redirect()->back();
        }
    }

    /**
     * Generate certificate automatically for eligible students
     */
    public function generateAutomatic(Request $request)
    {
        $this->validate($request, [
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        try {
            $student = Student::findOrFail($request->student_id);
            $course = Course::findOrFail($request->course_id);

            // Check eligibility
            if (!$this->completionService->isEligibleForCertificate($student, $course)) {
                $criteria = $this->completionService->getCompletionCriteria($student, $course);

                $missingCriteria = [];
                if (!$criteria['all_lessons_completed']) $missingCriteria[] = 'Complete all lessons';
                if (!$criteria['all_quizzes_passed']) $missingCriteria[] = 'Pass all quizzes';
                if (!$criteria['all_assignments_passed']) $missingCriteria[] = 'Pass all assignments';

                $this->setErrorMessage('Student is not eligible for certificate. Missing: ' . implode(', ', $missingCriteria));
                return redirect()->back();
            }

            $certificate = $this->generationService->generateCertificateIfEligible($student, $course);

            if ($certificate) {
                $this->setSuccessMessage('Certificate has been generated automatically.');
            } else {
                $this->setErrorMessage('Certificate already exists or generation failed.');
            }

            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Automatic certificate generation failed', [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'error' => $e->getMessage()
            ]);

            $this->setErrorMessage('Failed to generate certificate. Please try again.');
            return redirect()->back();
        }
    }

    /**
     * Update certificate
     */
    public function courseCertificateUpdate(Request $request, $id)
    {
        $this->validate($request, [
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'nullable|exists:trainers,id'
        ]);

        try {
            $certificate = Certificate::findOrFail($id);

            $certificate->update([
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'instructor_id' => $request->instructor_id,
                'generation_type' => 'manual', // Mark as manually updated
                'issued_at' => now()
            ]);

            // Regenerate PDF with updated information
            $this->generationService->regenerateCertificatePdf($certificate);

            $this->setSuccessMessage('Certificate has been updated successfully.');
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Certificate update failed', [
                'certificate_id' => $id,
                'error' => $e->getMessage()
            ]);

            $this->setErrorMessage('Failed to update certificate. Please try again.');
            return redirect()->back();
        }
    }

    /**
     * Download certificate PDF
     */
    public function downloadCertificate($id)
    {
        try {
            $certificate = Certificate::with(['student', 'course', 'instructor'])->findOrFail($id);
            return $this->generationService->downloadCertificatePdf($certificate);

        } catch (\Exception $e) {
            Log::error('Certificate download failed', [
                'certificate_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $errorMessage = 'Failed to download certificate.';
            if (str_contains($e->getMessage(), 'not found')) {
                $errorMessage = 'Certificate file not found. Please try regenerating the certificate.';
            } elseif (str_contains($e->getMessage(), 'storage')) {
                $errorMessage = 'Storage error occurred. Please contact administrator.';
            }

            return redirect()->back()->with('error', $errorMessage);
        }
    }

    /**
     * Regenerate certificate PDF
     */
    public function regeneratePdf($id)
    {
        try {
            $certificate = Certificate::with(['student', 'course', 'instructor'])->findOrFail($id);
            $this->generationService->regenerateCertificatePdf($certificate);

            $this->setSuccessMessage('Certificate PDF has been regenerated successfully.');
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Certificate PDF regeneration failed', [
                'certificate_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $errorMessage = 'Failed to regenerate certificate PDF. Please try again.';
            if (str_contains($e->getMessage(), 'student not found')) {
                $errorMessage = 'Certificate student data is missing. Please check the certificate.';
            } elseif (str_contains($e->getMessage(), 'course not found')) {
                $errorMessage = 'Certificate course data is missing. Please check the certificate.';
            } elseif (str_contains($e->getMessage(), 'storage')) {
                $errorMessage = 'Storage error occurred. Please contact administrator.';
            }

            $this->setErrorMessage($errorMessage);
            return redirect()->back();
        }
    }

    /**
     * Bulk generate certificates for a course
     */
    public function bulkGenerate(Request $request)
    {
        $this->validate($request, [
            'course_id' => 'required|exists:courses,id'
        ]);

        try {
            $course = Course::findOrFail($request->course_id);
            $results = $this->generationService->bulkGenerateCertificates($course);

            $message = "Bulk generation completed. Generated: {$results['generated']}, Skipped: {$results['skipped']}";

            if (!empty($results['errors'])) {
                $message .= ", Errors: " . count($results['errors']);
            }

            $this->setSuccessMessage($message);
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Bulk certificate generation failed', [
                'course_id' => $request->course_id,
                'error' => $e->getMessage()
            ]);

            $this->setErrorMessage('Bulk generation failed. Please try again.');
            return redirect()->back();
        }
    }

    /**
     * Get certificate analytics data
     */
    public function analytics()
    {
        $stats = $this->generationService->getCertificateStatistics();

        // Additional analytics
        $monthlyData = Certificate::selectRaw('MONTH(issued_at) as month, YEAR(issued_at) as year, COUNT(*) as count')
            ->where('issued_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $courseStats = Certificate::selectRaw('course_id, COUNT(*) as count')
            ->with('course:id,title')
            ->groupBy('course_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return view('backend.pages.course.certificate-analytics', compact('stats', 'monthlyData', 'courseStats'));
    }

    public function courseCertificateEdit($id)
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();
        $trainers = Trainer::where('is_active', true)->orderBy('name')->get();
        $certificate = Certificate::findOrFail($id);
        return view('backend.pages.course.certificate-edit', compact('students', 'courses', 'trainers', 'certificate'));
    }

    /**
     * Get batches for a specific course (AJAX)
     */
    public function getBatches(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $batches = \App\Models\Batch::where('course_id', $request->course_id)
            ->orderBy('batch_number', 'desc')
            ->get(['id', 'name', 'batch_number', 'is_active']);

        return response()->json($batches);
    }

    /**
     * Get students for a specific course and optionally batch (AJAX)
     */
    public function getStudents(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'batch_id' => 'nullable|exists:batches,id'
        ]);

        $query = Student::whereHas('studentCourses', function($q) use ($request) {
            $q->where('course_id', $request->course_id);

            if ($request->filled('batch_id')) {
                $q->where('batch_id', $request->batch_id);
            }
        });

        $students = $query->orderBy('name')->get(['id', 'name']);

        return response()->json($students);
    }



    /**
     * Delete certificate
     */
    public function courseCertificateDestroy($id)
    {
        try {
            $certificate = Certificate::findOrFail($id);

            // Delete PDF file if exists
            if ($certificate->pdf_path && \Storage::disk('public')->exists($certificate->pdf_path)) {
                \Storage::disk('public')->delete($certificate->pdf_path);
            }

            $certificate->delete();

            $this->setSuccessMessage('Certificate has been deleted successfully.');
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Certificate deletion failed', [
                'certificate_id' => $id,
                'error' => $e->getMessage()
            ]);

            $this->setErrorMessage('Failed to delete certificate. Please try again.');
            return redirect()->back();
        }
    }

    /**
     * Check student eligibility for certificate
     */
    public function checkEligibility(Request $request)
    {
        $this->validate($request, [
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        try {
            $student = Student::findOrFail($request->student_id);
            $course = Course::findOrFail($request->course_id);

            $isEligible = $this->completionService->isEligibleForCertificate($student, $course);
            $criteria = $this->completionService->getCompletionCriteria($student, $course);

            return response()->json([
                'eligible' => $isEligible,
                'criteria' => $criteria,
                'student_name' => $student->name,
                'course_title' => $course->title
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to check eligibility',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show certificate details page
     */
    public function show($id)
    {
        try {
            $certificate = Certificate::with(['student', 'course', 'instructor'])
                ->findOrFail($id);

            return view('backend.pages.course.certificate-show', compact('certificate'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Certificate not found.');
        }
    }

    /**
     * Export certificates data
     */
    public function export(Request $request)
    {
        $query = Certificate::with(['student', 'course', 'instructor']);

        // Apply same filters as list view
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('generation_type')) {
            $query->where('generation_type', $request->generation_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('issued_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('issued_at', '<=', $request->date_to);
        }

        $certificates = $query->orderBy('issued_at', 'desc')->get();

        $csvData = [];
        $csvData[] = [
            'Certificate ID',
            'Student Name',
            'Course Title',
            'Issue Date',
            'Generation Type',
            'Instructor',
            'Verification URL'
        ];

        foreach ($certificates as $certificate) {
            $csvData[] = [
                $certificate->certificate_id,
                $certificate->student->name ?? 'N/A',
                $certificate->course->title ?? 'N/A',
                $certificate->issued_at->format('Y-m-d H:i:s'),
                ucfirst($certificate->generation_type),
                $certificate->instructor->name ?? 'N/A',
                route('certificate.verify', $certificate->certificate_id)
            ];
        }

        $filename = 'certificates_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Helper method to set success message
     */
    public function setSuccessMessage($message)
    {
        session()->flash('success', $message);
    }

    /**
     * Helper method to set error message
     */
    public function setErrorMessage($message)
    {
        session()->flash('error', $message);
    }
}
