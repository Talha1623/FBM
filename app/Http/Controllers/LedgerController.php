<?php

namespace App\Http\Controllers;

use App\Models\Ledger;
use App\Models\Employee;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    /**
     * Display ledger page
     */
    public function index(Request $request)
    {
        $query = Ledger::with('employee');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('entry_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('entry_date', '<=', $request->date_to);
        }

        $ledgers = $query->orderBy('entry_date', 'desc')->orderBy('created_at', 'desc')->get();

        // Statistics
        $totalEntries = Ledger::count();
        $totalIncome = Ledger::where('type', 'income')->sum('amount');
        $totalExpense = Ledger::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $thisMonthIncome = Ledger::where('type', 'income')
            ->whereMonth('entry_date', now()->month)
            ->whereYear('entry_date', now()->year)
            ->sum('amount');
        $thisMonthExpense = Ledger::where('type', 'expense')
            ->whereMonth('entry_date', now()->month)
            ->whereYear('entry_date', now()->year)
            ->sum('amount');

        // Get unique categories for filter
        $categories = Ledger::whereNotNull('category')->distinct()->pluck('category');

        // Get employees for filter
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ledger.index', compact('ledgers', 'totalEntries', 'totalIncome', 'totalExpense', 'balance', 'thisMonthIncome', 'thisMonthExpense', 'categories', 'employees'));
    }

    /**
     * Store a new ledger entry (Manual entry - not from payment)
     */
    public function store(Request $request)
    {
        $request->validate([
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        Ledger::create($request->all());

        return redirect()->route('ledger.index')
            ->with('success', 'Ledger entry added successfully!');
    }

    /**
     * Update a ledger entry
     */
    public function update(Request $request, Ledger $ledger)
    {
        $request->validate([
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $ledger->update($request->all());

        return redirect()->route('ledger.index')
            ->with('success', 'Ledger entry updated successfully!');
    }

    /**
     * Delete a ledger entry
     */
    public function destroy(Ledger $ledger)
    {
        $ledger->delete();

        return redirect()->route('ledger.index')
            ->with('success', 'Ledger entry deleted successfully!');
    }
}

