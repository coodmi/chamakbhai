<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class CouponService
{
    public function store(array $data)
    {
        DB::beginTransaction();
        try {
            $data['code'] = strtoupper($data['code']);
            $data['created_by'] = Auth::id();
            
            $coupon = Coupon::create($data);
            
            DB::commit();
            return $coupon;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Coupon $coupon, array $data)
    {
        DB::beginTransaction();
        try {
            $data['code'] = strtoupper($data['code']);
            
            $coupon->update($data);
            
            DB::commit();
            return $coupon;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(Coupon $coupon)
    {
        if ($coupon->used_count > 0) {
            throw new Exception('Cannot delete coupon that has been used.');
        }

        return $coupon->delete();
    }

    public function toggleStatus(Coupon $coupon)
    {
        return $coupon->update(['is_active' => !$coupon->is_active]);
    }

    public function validateCoupon(string $code, float $amount, string $paymentType = 'full', $userId = null)
    {
        $coupon = Coupon::where('code', strtoupper($code))->first();

        if (!$coupon) {
            throw new Exception('Invalid coupon code.');
        }

        if (!$coupon->is_active) {
            throw new Exception('This coupon is no longer active.');
        }

        if ($coupon->is_expired) {
            throw new Exception('This coupon has expired.');
        }

        if (!$coupon->canBeUsedWith($paymentType)) {
            throw new Exception('Coupons cannot be used with installment payments.');
        }

        if ($coupon->is_usage_limit_reached) {
            throw new Exception('This coupon has reached its usage limit.');
        }

        if (!$coupon->isValidForAmount($amount)) {
            throw new Exception("Minimum order amount of ৳{$coupon->minimum_order_amount} required for this coupon.");
        }

        if ($userId && !$coupon->isValidForUser($userId)) {
            throw new Exception('You have already used this coupon.');
        }

        return $coupon;
    }

    public function applyCoupon(string $code, float $amount, string $paymentType = 'full', $userId = null)
    {
        $coupon = $this->validateCoupon($code, $amount, $paymentType, $userId);
        $discountAmount = $coupon->calculateDiscount($amount);

        return [
            'coupon' => $coupon,
            'discount_amount' => $discountAmount,
            'final_amount' => $amount - $discountAmount,
        ];
    }

    public function recordUsage(Coupon $coupon, Order $order, float $discountAmount, $userId = null)
    {
        DB::beginTransaction();
        try {
            // Create coupon usage record
            CouponUsage::create([
                'coupon_id' => $coupon->id,
                'user_id' => $userId,
                'user_email' => $order->email,
                'order_id' => $order->id,
                'order_amount' => $order->original_amount ?? $order->amount,
                'discount_amount' => $discountAmount,
            ]);

            // Increment coupon usage count
            $coupon->incrementUsage();

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getAnalytics()
    {
        $totalCoupons = Coupon::count();
        $activeCoupons = Coupon::active()->count();
        $expiredCoupons = Coupon::whereNotNull('expiry_date')
            ->where('expiry_date', '<', Carbon::today())
            ->count();
        
        $totalUsage = CouponUsage::count();
        $totalDiscountGiven = CouponUsage::sum('discount_amount');
        
        $topCoupons = Coupon::withCount('couponUsages')
            ->orderBy('coupon_usages_count', 'desc')
            ->limit(10)
            ->get();

        $recentUsage = CouponUsage::with(['coupon', 'user', 'order'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        $monthlyUsage = CouponUsage::selectRaw('MONTH(created_at) as month, COUNT(*) as count, SUM(discount_amount) as total_discount')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'total_coupons' => $totalCoupons,
            'active_coupons' => $activeCoupons,
            'expired_coupons' => $expiredCoupons,
            'total_usage' => $totalUsage,
            'total_discount_given' => $totalDiscountGiven,
            'top_coupons' => $topCoupons,
            'recent_usage' => $recentUsage,
            'monthly_usage' => $monthlyUsage,
        ];
    }

    public function generateCouponCode($prefix = '', $length = 8)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = $prefix;
        
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        // Ensure uniqueness
        while (Coupon::where('code', $code)->exists()) {
            $code = $prefix;
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[rand(0, strlen($characters) - 1)];
            }
        }

        return $code;
    }
}
