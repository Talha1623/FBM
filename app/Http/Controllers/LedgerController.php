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

        // Type filter removed - bas paise dene ka count hai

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

        // Calculate filtered totals (bas total amount)
        $filteredTotalAmount = $ledgers->sum('amount');

        // Get selected employee for specific employee total
        $selectedEmployee = null;
        $employeeTotalAmount = 0;
        if ($request->filled('employee_id')) {
            $selectedEmployee = Employee::find($request->employee_id);
            if ($selectedEmployee) {
                $employeeQuery = Ledger::where('employee_id', $request->employee_id);
                
                // Apply same filters for employee
                if ($request->filled('category')) {
                    $employeeQuery->where('category', $request->category);
                }
                if ($request->filled('date_from')) {
                    $employeeQuery->where('entry_date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $employeeQuery->where('entry_date', '<=', $request->date_to);
                }
                
                $employeeTotalAmount = $employeeQuery->sum('amount');
            }
        }

        // Overall Statistics (all time)
        $totalEntries = Ledger::count();
        $totalAmount = Ledger::sum('amount');
        $thisMonthAmount = Ledger::whereMonth('entry_date', now()->month)
            ->whereYear('entry_date', now()->year)
            ->sum('amount');

        // Get unique categories for filter
        $categories = Ledger::whereNotNull('category')->distinct()->pluck('category');

        // Get employees for filter
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ledger.index', compact(
            'ledgers', 
            'totalEntries', 
            'totalAmount',
            'thisMonthAmount',
            'categories', 
            'employees',
            'filteredTotalAmount',
            'selectedEmployee',
            'employeeTotalAmount'
        ));
    }

    /**
     * Store a new ledger entry (Manual entry - not from payment)
     */
    public function store(Request $request)
    {
        $request->validate([
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            // Type removed - bas payment tracking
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
            // Type removed - bas payment tracking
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

    /**
     * Print ledger entries (with filters)
     */
    public function print(Request $request)
    {
        $query = Ledger::with('employee');

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('date_from')) {
            $query->where('entry_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('entry_date', '<=', $request->date_to);
        }

        $ledgers = $query->orderBy('entry_date', 'desc')->orderBy('created_at', 'desc')->get();
        $filteredTotalAmount = $ledgers->sum('amount');

        $selectedEmployee = null;
        $employeeTotalAmount = 0;
        if ($request->filled('employee_id')) {
            $selectedEmployee = Employee::find($request->employee_id);
            if ($selectedEmployee) {
                $employeeQuery = Ledger::where('employee_id', $request->employee_id);
                
                if ($request->filled('category')) {
                    $employeeQuery->where('category', $request->category);
                }
                if ($request->filled('date_from')) {
                    $employeeQuery->where('entry_date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $employeeQuery->where('entry_date', '<=', $request->date_to);
                }
                
                $employeeTotalAmount = $employeeQuery->sum('amount');
            }
        }

        return view('ledger.print', compact('ledgers', 'filteredTotalAmount', 'selectedEmployee', 'employeeTotalAmount'));
    }
}

