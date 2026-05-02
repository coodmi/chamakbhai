<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponStoreRequest;
use App\Http\Requests\CouponUpdateRequest;
use App\Models\Coupon;
use App\Services\CouponService;
use Exception;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    protected $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->middleware('auth');
        $this->couponService = $couponService;
    }

    public function index()
    {
        $coupons = Coupon::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('backend.pages.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('backend.pages.coupons.create');
    }

    public function store(CouponStoreRequest $request)
    {
        try {
            $this->couponService->store($request->validated());
            $this->setSuccessMessage('Coupon has been created successfully.');
            return redirect()->route('admin.coupons.index');
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Coupon $coupon)
    {
        $coupon->load(['creator', 'couponUsages.user', 'couponUsages.order']);
        return view('backend.pages.coupons.show', compact('coupon'));
    }

    public function edit(Coupon $coupon)
    {
        return view('backend.pages.coupons.edit', compact('coupon'));
    }

    public function update(CouponUpdateRequest $request, Coupon $coupon)
    {
        try {
            $this->couponService->update($coupon, $request->validated());
            $this->setSuccessMessage('Coupon has been updated successfully.');
            return redirect()->route('admin.coupons.index');
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Coupon $coupon)
    {
        try {
            $this->couponService->delete($coupon);
            $this->setSuccessMessage('Coupon has been deleted successfully.');
            return redirect()->route('admin.coupons.index');
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function toggleStatus(Coupon $coupon)
    {
        try {
            $this->couponService->toggleStatus($coupon);
            $status = $coupon->is_active ? 'activated' : 'deactivated';
            $this->setSuccessMessage("Coupon has been {$status} successfully.");
            return redirect()->back();
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function analytics()
    {
        $analytics = $this->couponService->getAnalytics();
        return view('backend.pages.coupons.analytics', compact('analytics'));
    }
}
