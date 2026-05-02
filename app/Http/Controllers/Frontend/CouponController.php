<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    protected $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    /**
     * Validate and apply a coupon code
     */
    public function apply(Request $request): JsonResponse
    {
        // Validate request data
        try {
            $request->validate([
                'code' => 'required|string|max:50',
                'amount' => 'required|numeric|min:0',
                'payment_type' => 'required|string|in:full,installment',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data.',
                'errors' => $e->errors(),
            ], 422);
        }

        try {
            // Get user ID if authenticated, null if guest
            $userId = auth()->guard('student')->check() ? auth()->guard('student')->id() : null;

            $result = $this->couponService->applyCoupon(
                $request->code,
                $request->amount,
                $request->payment_type,
                $userId
            );

            return response()->json([
                'success' => true,
                'message' => 'Coupon applied successfully!',
                'data' => [
                    'coupon_code' => $result['coupon']->code,
                    'discount_type' => $result['coupon']->discount_type,
                    'discount_value' => $result['coupon']->discount_value,
                    'discount_amount' => $result['discount_amount'],
                    'original_amount' => $request->amount,
                    'final_amount' => $result['final_amount'],
                    'formatted_discount' => $result['coupon']->formatted_discount,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Coupon application failed', [
                'user_id' => auth()->guard('student')->id(),
                'code' => $request->code,
                'amount' => $request->amount,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove applied coupon
     */
    public function remove(Request $request): JsonResponse
    {
        try {
            // Here you could add logic to remove coupon from session or database
            // For now, we'll just return success
            return response()->json([
                'success' => true,
                'message' => 'Coupon removed successfully!',
            ]);
        } catch (\Exception $e) {
            \Log::error('Coupon removal failed', [
                'user_id' => auth()->guard('student')->check() ? auth()->guard('student')->id() : 'guest',
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to remove coupon. Please try again.',
            ], 422);
        }
    }

    /**
     * Get coupon details for preview
     */
    public function preview(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        try {
            $coupon = \App\Models\Coupon::where('code', strtoupper($request->code))
                ->active()
                ->first();

            if (!$coupon) {
                throw new \Exception('Invalid coupon code.');
            }

            if ($coupon->is_expired) {
                throw new \Exception('This coupon has expired.');
            }

            if ($coupon->is_usage_limit_reached) {
                throw new \Exception('This coupon has reached its usage limit.');
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'code' => $coupon->code,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => $coupon->discount_value,
                    'formatted_discount' => $coupon->formatted_discount,
                    'minimum_order_amount' => $coupon->minimum_order_amount,
                    'description' => $coupon->description,
                    'expiry_date' => $coupon->expiry_date?->format('M d, Y'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
