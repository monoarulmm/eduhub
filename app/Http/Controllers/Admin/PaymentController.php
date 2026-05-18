<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Studentadmit;
use App\Models\Payment;

use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class PaymentController extends Controller
{

    // ফি তালিকা
    public function index(Request $request, Studentadmit $student)
    {
        $query = $student->payments();

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        $payments = $query->orderBy('paid_at')->get();
        $total = $payments->sum('amount');

        return view('content.admin.payments.index', compact('student', 'payments', 'total'));
    }

    // নতুন ফি যোগ ফর্ম
    public function create(Studentadmit $student)
    {
        return view('content.admin.payments.create', compact('student'));
    }

    // ফি সংরক্ষণ
    public function store(Request $request, Studentadmit $student)
    {
        $request->validate([
            'fee_type' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'year' => 'required|integer',
            'month' => 'nullable|string',
            'week' => 'nullable|string',
            'paid_at' => 'nullable|date',
            'payment_method' => 'nullable|string',
        ]);

        $student->payments()->create($request->all());

        return redirect()
            ->route('payments.index', $student)
            ->with('success', 'ফি সফলভাবে যোগ হয়েছে!');
    }


    public function receipt(Request $request, Studentadmit $student, Payment $payment)
    {
        // Get all payments of this student
        $payments = $student->payments;

        // Generate PDF
        $pdf = Pdf::loadView('pdf.receipt', compact('student', 'payment', 'payments'))
            ->setPaper('a4', 'landscape');

        // যদি URL এ ?print=true থাকে
        if ($request->query('print')) {
            // ব্রাউজারে দেখাবে → ইউজার প্রিন্ট করতে পারবে
            return $pdf->stream("receipt_{$student->id}_{$payment->id}.pdf");
        }

        // না হলে ডাউনলোড হবে
        return $pdf->download("receipt_{$student->id}_{$payment->id}.pdf");
    }
}
