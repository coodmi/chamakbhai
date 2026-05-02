<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CertificateVerificationController extends Controller
{
    /**
     * Show certificate verification page
     */
    public function verify($certificateId = null)
    {
        $certificate = null;
        $verificationResult = null;

        if ($certificateId) {
            $verificationResult = $this->verifyCertificate($certificateId);
            $certificate = $verificationResult['certificate'] ?? null;
        }

        return view('certificates.verify', compact('certificate', 'verificationResult', 'certificateId'));
    }

    /**
     * Verify certificate via AJAX
     */
    public function verifyAjax(Request $request)
    {
        $request->validate([
            'certificate_id' => 'required|string|max:50'
        ]);

        $result = $this->verifyCertificate($request->certificate_id);

        return response()->json($result);
    }

    /**
     * Verify certificate by ID
     */
    protected function verifyCertificate(string $certificateId): array
    {
        try {
            $certificate = Certificate::where('certificate_id', $certificateId)
                ->with(['student', 'course', 'instructor'])
                ->first();

            if (!$certificate) {
                return [
                    'status' => 'invalid',
                    'message' => 'Certificate not found. Please check the certificate ID and try again.',
                    'certificate' => null
                ];
            }

            // Update verification timestamp
            $certificate->markAsVerified();

            // Log verification attempt
            Log::info('Certificate verified', [
                'certificate_id' => $certificateId,
                'student_id' => $certificate->student_id,
                'course_id' => $certificate->course_id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);

            return [
                'status' => 'valid',
                'message' => 'Certificate is authentic and verified.',
                'certificate' => $certificate,
                'verification_details' => [
                    'verified_at' => now()->format('F j, Y \a\t g:i A'),
                    'issued_date' => $certificate->issued_at->format('F j, Y'),
                    'generation_type' => $certificate->generation_type,
                    'template_version' => $certificate->template_version,
                    'completion_criteria' => $certificate->completion_criteria
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Certificate verification error', [
                'certificate_id' => $certificateId,
                'error' => $e->getMessage(),
                'ip_address' => request()->ip()
            ]);

            return [
                'status' => 'error',
                'message' => 'An error occurred while verifying the certificate. Please try again later.',
                'certificate' => null
            ];
        }
    }

    /**
     * Download verified certificate
     */
    public function download($certificateId)
    {
        $certificate = Certificate::where('certificate_id', $certificateId)
            ->with(['student', 'course'])
            ->first();

        if (!$certificate) {
            abort(404, 'Certificate not found');
        }

        // Use the certificate generation service to download
        $generationService = app(\App\Services\CertificateGenerationService::class);
        
        try {
            return $generationService->downloadCertificatePdf($certificate);
        } catch (\Exception $e) {
            Log::error('Certificate download error', [
                'certificate_id' => $certificateId,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Unable to download certificate. Please try again later.');
        }
    }

    /**
     * Get certificate verification statistics (for admin)
     */
    public function getVerificationStats()
    {
        $stats = [
            'total_verifications' => Certificate::whereNotNull('verified_at')->count(),
            'verifications_today' => Certificate::whereDate('verified_at', today())->count(),
            'verifications_this_week' => Certificate::whereBetween('verified_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
            'verifications_this_month' => Certificate::whereMonth('verified_at', now()->month)
                ->whereYear('verified_at', now()->year)
                ->count(),
            'most_verified_certificates' => Certificate::selectRaw('certificate_id, COUNT(*) as verification_count')
                ->whereNotNull('verified_at')
                ->groupBy('certificate_id')
                ->orderByDesc('verification_count')
                ->limit(10)
                ->get(),
            'recent_verifications' => Certificate::with(['student', 'course'])
                ->whereNotNull('verified_at')
                ->orderByDesc('verified_at')
                ->limit(20)
                ->get()
        ];

        return response()->json($stats);
    }

    /**
     * Bulk verify certificates (for admin testing)
     */
    public function bulkVerify(Request $request)
    {
        $request->validate([
            'certificate_ids' => 'required|array',
            'certificate_ids.*' => 'string|max:50'
        ]);

        $results = [];

        foreach ($request->certificate_ids as $certificateId) {
            $results[$certificateId] = $this->verifyCertificate($certificateId);
        }

        return response()->json([
            'message' => 'Bulk verification completed',
            'results' => $results
        ]);
    }

    /**
     * Check certificate authenticity with detailed validation
     */
    public function authenticityCheck($certificateId)
    {
        $certificate = Certificate::where('certificate_id', $certificateId)
            ->with(['student', 'course', 'instructor'])
            ->first();

        if (!$certificate) {
            return response()->json([
                'authentic' => false,
                'message' => 'Certificate not found'
            ], 404);
        }

        // Perform detailed authenticity checks
        $checks = [
            'certificate_exists' => true,
            'student_exists' => !is_null($certificate->student),
            'course_exists' => !is_null($certificate->course),
            'valid_issue_date' => $certificate->issued_at && $certificate->issued_at <= now(),
            'valid_template_version' => !empty($certificate->template_version),
            'has_completion_criteria' => !empty($certificate->completion_criteria),
            'qr_code_matches' => $this->validateQrCode($certificate)
        ];

        $authentic = collect($checks)->every(fn($check) => $check === true);

        return response()->json([
            'authentic' => $authentic,
            'certificate_id' => $certificate->certificate_id,
            'checks' => $checks,
            'certificate_details' => [
                'student_name' => $certificate->student->name ?? 'Unknown',
                'course_title' => $certificate->course->title ?? 'Unknown',
                'issued_date' => $certificate->issued_at->format('F j, Y'),
                'instructor_name' => $certificate->instructor->name ?? 'Unknown',
                'generation_type' => $certificate->generation_type
            ]
        ]);
    }

    /**
     * Validate QR code data
     */
    protected function validateQrCode(Certificate $certificate): bool
    {
        if (empty($certificate->qr_code_data)) {
            return false;
        }

        $expectedUrl = route('certificate.verify', $certificate->certificate_id);
        return $certificate->qr_code_data === $expectedUrl;
    }
}
