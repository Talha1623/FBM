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

        // Ledger Statistics - Removed expense, only total amount
        $totalLedgerEntries = Ledger::count();
        $totalLedgerAmount = Ledger::sum('amount');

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

        // Chart Data - Last 6 months payment data
        $monthlyPayments = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyPayments[] = Payment::where('status', 'completed')
                ->whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount');
        }

        // Employee Status Distribution
        $employeeStatusData = [
            'active' => Employee::where('status', 'active')->count(),
            'inactive' => Employee::where('status', 'inactive')->count(),
        ];

        // Payment Status Distribution
        $paymentStatusData = [
            'completed' => Payment::where('status', 'completed')->count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'cancelled' => Payment::where('status', 'cancelled')->count(),
        ];

        // Top 5 Employees by Payment Amount (Last 30 days)
        $topEmployees = Payment::selectRaw('employee_id, SUM(amount) as total_amount')
            ->where('status', 'completed')
            ->where('payment_date', '>=', now()->subDays(30))
            ->groupBy('employee_id')
            ->orderBy('total_amount', 'desc')
            ->limit(5)
            ->with('employee')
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
            'totalLedgerAmount',
            'recentPayments',
            'recentEmployees',
            'monthlyPayments',
            'monthlyLabels',
            'employeeStatusData',
            'paymentStatusData',
            'topEmployees'
        ));
    }
}

