<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Employee;
use App\Models\Ledger;
use Illuminate\Http\Request;

class PayController extends Controller
{
    /**
     * Display pay management page
     */
    public function index(Request $request)
    {
        $query = Payment::with('employee');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('reference_number', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('payment_date', 'desc')->orderBy('created_at', 'desc')->get();

        // Statistics
        $totalPayments = Payment::count();
        $totalAmount = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->count();
        $thisMonthAmount = Payment::where('status', 'completed')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        // Check which employees already have payment this month
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $employeesWithPayment = Payment::whereMonth('payment_date', $currentMonth)
            ->whereYear('payment_date', $currentYear)
            ->where('status', 'completed')
            ->pluck('employee_id')
            ->toArray();

        return view('pay.index', compact('payments', 'totalPayments', 'totalAmount', 'pendingPayments', 'thisMonthAmount', 'employees', 'employeesWithPayment', 'currentMonth', 'currentYear'));
    }

    /**
     * Store a new payment
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,cancelled',
            'reference_number' => 'nullable|string|max:255',
        ]);

        // Check if payment already exists for this employee in the same month
        $paymentDate = \Carbon\Carbon::parse($request->payment_date);
        $existingPayment = Payment::where('employee_id', $request->employee_id)
            ->whereMonth('payment_date', $paymentDate->month)
            ->whereYear('payment_date', $paymentDate->year)
            ->where('status', 'completed')
            ->first();

        if ($existingPayment && $request->status === 'completed') {
            return redirect()->route('pay.index')
                ->with('error', 'Payment already exists for this employee in ' . $paymentDate->format('F Y') . '. Please edit the existing payment instead.');
        }

        $payment = Payment::create($request->all());

        // Automatically create ledger entry for salary payment
        if ($payment->status === 'completed') {
            $employee = Employee::find($payment->employee_id);
            Ledger::create([
                'employee_id' => $payment->employee_id,
                'payment_id' => $payment->id,
                'entry_date' => $payment->payment_date,
                'description' => 'Salary Payment - ' . $employee->name,
                'type' => 'expense',
                'amount' => $payment->amount,
                'category' => 'Salary',
                'reference_number' => $payment->reference_number,
                'notes' => $payment->description ?? 'Salary payment for ' . $employee->name,
            ]);
        }

        // Redirect to print page after payment creation
        return redirect()->route('pay.print', $payment)
            ->with('success', 'Payment added successfully!');
    }

    /**
     * Show the form for editing the specified payment
     */
    public function edit(Payment $payment)
    {
        $employees = Employee::where('status', 'active')->orderBy('name')->get();
        return view('pay.edit', compact('payment', 'employees'));
    }

    /**
     * Update a payment
     */
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,cancelled',
            'reference_number' => 'nullable|string|max:255',
        ]);

        // Check if payment already exists for this employee in the same month (excluding current payment)
        $paymentDate = \Carbon\Carbon::parse($request->payment_date);
        $existingPayment = Payment::where('employee_id', $request->employee_id)
            ->whereMonth('payment_date', $paymentDate->month)
            ->whereYear('payment_date', $paymentDate->year)
            ->where('status', 'completed')
            ->where('id', '!=', $payment->id)
            ->first();

        if ($existingPayment && $request->status === 'completed') {
            return redirect()->route('pay.index')
                ->with('error', 'Another payment already exists for this employee in ' . $paymentDate->format('F Y') . '.');
        }

        $oldStatus = $payment->status;
        $payment->update($request->all());

        // Update or create ledger entry
        $ledger = Ledger::where('payment_id', $payment->id)->first();
        $employee = Employee::find($payment->employee_id);

        if ($payment->status === 'completed') {
            if ($ledger) {
                $ledger->update([
                    'entry_date' => $payment->payment_date,
                    'description' => 'Salary Payment - ' . $employee->name,
                    'amount' => $payment->amount,
                    'reference_number' => $payment->reference_number,
                    'notes' => $payment->description ?? 'Salary payment for ' . $employee->name,
                ]);
            } else {
                Ledger::create([
                    'employee_id' => $payment->employee_id,
                    'payment_id' => $payment->id,
                    'entry_date' => $payment->payment_date,
                    'description' => 'Salary Payment - ' . $employee->name,
                    'type' => 'expense',
                    'amount' => $payment->amount,
                    'category' => 'Salary',
                    'reference_number' => $payment->reference_number,
                    'notes' => $payment->description ?? 'Salary payment for ' . $employee->name,
                ]);
            }
        } elseif ($ledger && $oldStatus === 'completed') {
            // If payment status changed from completed, delete ledger entry
            $ledger->delete();
        }

        return redirect()->route('pay.index')
            ->with('success', 'Payment updated successfully!');
    }

    /**
     * Delete a payment
     */
    public function destroy(Payment $payment)
    {
        // Delete associated ledger entry
        Ledger::where('payment_id', $payment->id)->delete();
        
        $payment->delete();

        return redirect()->route('pay.index')
            ->with('success', 'Payment deleted successfully!');
    }

    /**
     * Print payment receipt (thermal)
     */
    public function print(Payment $payment)
    {
        $payment->load('employee');
        return view('pay.print', compact('payment'));
    }
}

