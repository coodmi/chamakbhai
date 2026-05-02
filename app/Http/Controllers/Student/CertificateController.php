<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateGenerationService;
use App\Services\CertificateCompletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
     * Display student's certificates
     */
    public function index()
    {
        try {
            $student = Auth::guard('student')->user();

            if (!$student) {
                return redirect()->route('student.login')->with('error', 'Please login to access certificates.');
            }

            // Get all certificates for this student
            $certificates = Certificate::where('student_id', $student->id)
                ->with(['course', 'instructor'])
                ->orderBy('issued_at', 'desc')
                ->get();

            // Get courses the student is enrolled in
            $eligibilityData = [];
            try {
                $enrolledCourses = $student->studentCourses()
                    ->with('course')
                    ->get()
                    ->pluck('course')
                    ->filter();

                // Create eligibility data for each enrolled course
                foreach ($enrolledCourses as $course) {
                    // Check if certificate already exists
                    $existingCertificate = $certificates->where('course_id', $course->id)->first();

                    $eligibilityData[$course->id] = [
                        'course' => $course,
                        'is_eligible' => false, // Will be checked via AJAX if needed
                        'criteria' => [],
                        'has_certificate' => !is_null($existingCertificate),
                        'certificate' => $existingCertificate
                    ];
                }
            } catch (\Exception $e) {
                // Log error but continue
                \Log::error('Error fetching enrolled courses: ' . $e->getMessage());
            }

            return view('frontend.userPanel.student.certificates.index', compact('certificates', 'eligibilityData'));

        } catch (\Exception $e) {
            \Log::error('Error in student certificates index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load certificates. Please try again.');
        }
    }

    /**
     * Show certificate details
     */
    public function show($id)
    {
        $student = Auth::guard('student')->user();
        
        $certificate = Certificate::where('student_id', $student->id)
            ->where('id', $id)
            ->with(['course', 'instructor'])
            ->firstOrFail();

        return view('frontend.userPanel.student.certificates.show', compact('certificate'));
    }

    /**
     * Download certificate PDF
     */
    public function download($id)
    {
        $student = Auth::guard('student')->user();
        
        $certificate = Certificate::where('student_id', $student->id)
            ->where('id', $id)
            ->firstOrFail();

        try {
            return $this->generationService->downloadCertificatePdf($certificate);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to download certificate. Please try again later.');
        }
    }

    /**
     * Request certificate generation (if eligible)
     */
    public function requestCertificate(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = Auth::guard('student')->user();
        $course = \App\Models\Course::findOrFail($request->course_id);

        // Check if student is enrolled in the course
        $isEnrolled = $student->studentCourses()
            ->where('course_id', $course->id)
            ->exists();

        if (!$isEnrolled) {
            return redirect()->back()->with('error', 'You are not enrolled in this course.');
        }

        // Check if certificate already exists
        $existingCertificate = Certificate::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingCertificate) {
            return redirect()->back()->with('info', 'You already have a certificate for this course.');
        }

        // Check eligibility
        if (!$this->completionService->isEligibleForCertificate($student, $course)) {
            $criteria = $this->completionService->getCompletionCriteria($student, $course);
            
            $missingCriteria = [];
            if (!$criteria['all_lessons_completed']) $missingCriteria[] = 'Complete all lessons';
            if (!$criteria['all_quizzes_passed']) $missingCriteria[] = 'Pass all quizzes';
            if (!$criteria['all_assignments_passed']) $missingCriteria[] = 'Pass all assignments';

            return redirect()->back()->with('error', 'You are not eligible for a certificate yet. Please: ' . implode(', ', $missingCriteria));
        }

        try {
            // Generate certificate
            $certificate = $this->generationService->generateCertificateIfEligible($student, $course);

            if ($certificate) {
                return redirect()->back()->with('success', 'Congratulations! Your certificate has been generated successfully.');
            } else {
                return redirect()->back()->with('error', 'Unable to generate certificate. Please contact support.');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while generating your certificate. Please try again later.');
        }
    }

    /**
     * Get certificate completion progress for AJAX
     */
    public function getProgress(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = Auth::guard('student')->user();
        $course = \App\Models\Course::findOrFail($request->course_id);

        $criteria = $this->completionService->getCompletionCriteria($student, $course);
        $isEligible = $this->completionService->isEligibleForCertificate($student, $course);

        return response()->json([
            'eligible' => $isEligible,
            'criteria' => $criteria,
            'course_title' => $course->title
        ]);
    }

    /**
     * Verify certificate (redirect to public verification)
     */
    public function verify($certificateId)
    {
        return redirect()->route('certificate.verify', $certificateId);
    }
}
