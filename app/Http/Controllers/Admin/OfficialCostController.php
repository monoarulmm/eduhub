<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\OfficialCost;
use App\Models\Payment;
use Carbon\Carbon;
class OfficialCostController extends Controller
{
      public function index()
    {
        $costs = OfficialCost::latest()->paginate(10);
        return view('content.admin.official_cost.index', compact('costs'));
    }

    public function create()
    {
        return view('content.admin.official_cost.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
    
            'fee_type' => 'required|string|max:100',
            'fee_desc' => 'required|string',
            'amount'   => 'required|numeric|min:0',
            'month'    => 'nullable|string|max:20',
        ]);

        OfficialCost::create($request->all());

        return redirect()->route('official_costs.store')
                         ->with('success', 'Official cost added successfully!');
    }

    public function edit(OfficialCost $officialCost)
    {
        return view('content.admin.official_cost.edit', compact('officialCost'));
    }

    public function update(Request $request, OfficialCost $OfficialCost)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'fee_type' => 'required|string|max:100',
            'fee_desc' => 'required|string',
            'amount'   => 'required|numeric|min:0',
            'month'    => 'nullable|string|max:20',
        ]);

        $OfficialCost->update($request->all());

        return redirect()->route('official_costs.index')
                         ->with('success', 'Official cost updated successfully!');
    }

    public function destroy(OfficialCost $OfficialCost)
    {
        $OfficialCost->delete();
        return redirect()->route('official_costs.index')
                         ->with('success', 'Official cost deleted successfully!');
    }
    // ✅ Monthly Report
    public function monthlyReport(Request $request)
    {
        $selectedMonth = $request->input('month', date('F'));
        $year = $request->input('year', date('Y'));

        // Convert মাস নামকে month number এ (যেমন "September" -> 09)
        $monthNumber = date('m', strtotime($selectedMonth));

        $monthlyCosts = OfficialCost::where('month', $selectedMonth)
                        ->whereYear('created_at', $year)
                        ->sum('amount');

        // $monthlyPayments = Payment::whereMonth('paid_at', $monthNumber)
        //                 ->whereYear('paid_at', $year)
        //                 ->sum('amount');
  // Student Payments (payment table) — month title থেকে direct filter
    $monthlyPayments = Payment::where('month', $selectedMonth)
                        ->whereYear('paid_at', $year)
                        ->sum('amount');
        $balance = $monthlyPayments - $monthlyCosts;

        $months = [
            'January','February','March','April','May','June',
            'July','August','September','October','November','December'
        ];

        return view('content.admin.reports.monthly', data: compact(
            'selectedMonth','year','monthlyCosts','monthlyPayments','balance','months'
        ));
    }

    // ✅ Yearly Report
    public function yearlyReport(Request $request)
    {
        $year = $request->input('year', date('Y'));

        $yearlyCosts = OfficialCost::whereYear('created_at', $year)->sum('amount');
        $yearlyPayments = Payment::whereYear('paid_at', $year)->sum('amount');

        $balance = $yearlyPayments - $yearlyCosts;

        return view('content.admin.reports.yearly', compact(
            'year','yearlyCosts','yearlyPayments','balance'
        ));
    }

}
