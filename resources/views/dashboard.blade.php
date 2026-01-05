@extends('layouts.sidebar')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 12px;
        margin-bottom: 30px;
    }

    .stat-card {
        border-radius: 10px;
        padding: 15px 18px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        border: none;
    }


    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-card.card-employees {
        background: #45c8f4;
        color: white;
    }

    .stat-card.card-active {
        background: #211955;
        color: white;
    }

    .stat-card.card-payments {
        background: #45c8f4;
        color: white;
    }

    .stat-card.card-paid {
        background: #211955;
        color: white;
    }

    .stat-card.card-income {
        background: #45c8f4;
        color: white;
    }

    .stat-card.card-expense {
        background: #211955;
        color: white;
    }

    .stat-card.card-balance {
        background: #45c8f4;
        color: white;
    }

    .stat-card-value {
        font-size: 28px;
        font-weight: 700;
        color: white;
        margin-bottom: 5px;
        line-height: 1;
    }

    .stat-card-label {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .dashboard-card {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .dashboard-card-icon {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
    }

    .dashboard-card-title {
        color: #333;
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .dashboard-card-description {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .dashboard-card-link {
        color: #003471;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .dashboard-card-link:hover {
        text-decoration: underline;
    }

    .card-employees {
        border-top: 4px solid #211955;
    }

    .card-pay {
        border-top: 4px solid #45c8f4;
    }

    .card-ledger {
        border-top: 4px solid #211955;
    }

    .recent-section {
        margin-top: 40px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 25px;
    }

    .recent-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .recent-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f3f4f6;
    }

    .recent-card-title {
        color: #333;
        font-size: 18px;
        font-weight: 600;
    }

    .recent-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .recent-item {
        padding: 12px 0;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .recent-item-name {
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }

    .recent-item-detail {
        color: #666;
        font-size: 13px;
        margin-top: 3px;
    }

    .recent-item-amount {
        color: #10b981;
        font-weight: 600;
        font-size: 14px;
    }

    .recent-item-date {
        color: #999;
        font-size: 12px;
    }

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-card-value {
            font-size: 24px;
        }

        .stat-card-label {
            font-size: 10px;
        }

        .recent-section {
            grid-template-columns: 1fr;
        }
    }
</style>

<div>
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card card-employees">
            <div class="stat-card-value">{{ $totalEmployees }}</div>
            <div class="stat-card-label">Total Employees</div>
        </div>
        <div class="stat-card card-active">
            <div class="stat-card-value">{{ $activeEmployees }}</div>
            <div class="stat-card-label">Active Employees</div>
        </div>
        <div class="stat-card card-payments">
            <div class="stat-card-value">{{ $totalPayments }}</div>
            <div class="stat-card-label">Total Payments</div>
        </div>
        <div class="stat-card card-paid">
            <div class="stat-card-value">Rs. {{ number_format($totalPaid, 0) }}</div>
            <div class="stat-card-label">Total Paid</div>
        </div>
        <div class="stat-card card-income">
            <div class="stat-card-value">Rs. {{ number_format($totalIncome, 0) }}</div>
            <div class="stat-card-label">Total Income</div>
        </div>
        <div class="stat-card card-expense">
            <div class="stat-card-value">Rs. {{ number_format($totalExpense, 0) }}</div>
            <div class="stat-card-label">Total Expense</div>
        </div>
        <div class="stat-card card-balance">
            <div class="stat-card-value">Rs. {{ number_format($balance, 0) }}</div>
            <div class="stat-card-label">Balance</div>
        </div>
    </div>

    <!-- Quick Access Cards -->
    <div class="dashboard-cards">
        <a href="{{ route('employees.index') }}" class="dashboard-card card-employees">
            <div class="dashboard-card-title">Employees</div>
            <div class="dashboard-card-description">
                Manage your employees, view their details, and track employee information.
            </div>
            <span class="dashboard-card-link">
                View Employees →
            </span>
        </a>

        <a href="{{ route('pay.index') }}" class="dashboard-card card-pay">
            <div class="dashboard-card-title">Pay</div>
            <div class="dashboard-card-description">
                Process payments, manage salaries, and track financial transactions.
            </div>
            <span class="dashboard-card-link">
                View Payments →
            </span>
        </a>

        <a href="{{ route('ledger.index') }}" class="dashboard-card card-ledger">
            <div class="dashboard-card-title">Ledger</div>
            <div class="dashboard-card-description">
                View financial records, track transactions, and manage accounting entries.
            </div>
            <span class="dashboard-card-link">
                View Ledger →
            </span>
        </a>
    </div>

    <!-- Recent Activity -->
    <div class="recent-section">
        <div class="recent-card">
            <div class="recent-card-header">
                <h3 class="recent-card-title">Recent Payments</h3>
                <a href="{{ route('pay.index') }}" style="color: #003471; font-size: 13px; text-decoration: none;">View All →</a>
            </div>
            @if($recentPayments->count() > 0)
                <ul class="recent-list">
                    @foreach($recentPayments as $payment)
                        <li class="recent-item">
                            <div>
                                <div class="recent-item-name">{{ $payment->employee->name }}</div>
                                <div class="recent-item-detail">{{ $payment->payment_date->format('d M Y') }}</div>
                            </div>
                            <div style="text-align: right;">
                                <div class="recent-item-amount">Rs. {{ number_format($payment->amount, 0) }}</div>
                                <div class="recent-item-date">{{ $payment->status }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: #666; text-align: center; padding: 20px;">No recent payments</p>
            @endif
        </div>

        <div class="recent-card">
            <div class="recent-card-header">
                <h3 class="recent-card-title">Recent Employees</h3>
                <a href="{{ route('employees.index') }}" style="color: #003471; font-size: 13px; text-decoration: none;">View All →</a>
            </div>
            @if($recentEmployees->count() > 0)
                <ul class="recent-list">
                    @foreach($recentEmployees as $employee)
                        <li class="recent-item">
                            <div>
                                <div class="recent-item-name">{{ $employee->name }}</div>
                                <div class="recent-item-detail">{{ $employee->email }}</div>
                            </div>
                            <div style="text-align: right;">
                                <div class="recent-item-amount">{{ $employee->position ?? 'N/A' }}</div>
                                <div class="recent-item-date">{{ $employee->status }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: #666; text-align: center; padding: 20px;">No recent employees</p>
            @endif
        </div>
    </div>
</div>
@endsection
