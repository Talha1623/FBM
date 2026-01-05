<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payment;
use App\Models\Ledger;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the dashboard
     */
    public function index()
    {
        // Employee Statistics
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $inactiveEmployees = Employee::where('status', 'inactive')->count();
        $totalSalary = Employee::sum('salary');

        // Payment Statistics
        $totalPayments = Payment::count();
        $totalPaid = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->count();
        $thisMonthPayments = Payment::where('status', 'completed')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // Ledger Statistics
        $totalLedgerEntries = Ledger::count();
        $totalIncome = Ledger::where('type', 'income')->sum('amount');
        $totalExpense = Ledger::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $thisMonthExpense = Ledger::where('type', 'expense')
            ->whereMonth('entry_date', now()->month)
            ->whereYear('entry_date', now()->year)
            ->sum('amount');

        // Recent Payments
        $recentPayments = Payment::with('employee')
            ->orderBy('payment_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent Employees
        $recentEmployees = Employee::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'totalSalary',
            'totalPayments',
            'totalPaid',
            'pendingPayments',
            'thisMonthPayments',
            'totalLedgerEntries',
            'totalIncome',
            'totalExpense',
            'balance',
            'thisMonthExpense',
            'recentPayments',
            'recentEmployees'
        ));
    }
}

