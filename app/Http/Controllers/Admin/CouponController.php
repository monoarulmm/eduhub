<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index() {
        $coupons = Coupon::latest()->paginate(10);
        return view('content.admin.coupons.index', compact('coupons'));
    }

    public function create() {
        return view('content.admin.coupons.create');
    }

    public function store(Request $request) {
        $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'discount' => 'required|numeric|min:0',
            'type' => 'required|in:product,course,all', // corrected
            'expiry_date' => 'nullable|date',
        ]);

        Coupon::create($request->all());
        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon) {
        return view('content.admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon) {
        $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $coupon->id,
            'discount' => 'required|numeric|min:0',
            'type' => 'required|in:product,course,all', // corrected
            'expiry_date' => 'nullable|date',
        ]);

        $coupon->update($request->all());
        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon) {
        $coupon->delete();
        return redirect()->route('coupons.index')->with('success', 'Coupon deleted.');
    }
}
