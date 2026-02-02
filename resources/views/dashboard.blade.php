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

        .charts-grid {
            grid-template-columns: 1fr !important;
        }

        .chart-card {
            padding: 20px !important;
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
        <div class="stat-card card-paid">
            <div class="stat-card-value">Rs. {{ number_format($thisMonthPayments, 0) }}</div>
            <div class="stat-card-label">This Month Paid</div>
        </div>
        <div class="stat-card card-payments">
            <div class="stat-card-value">{{ $pendingPayments }}</div>
            <div class="stat-card-label">Pending Payments</div>
        </div>
        <div class="stat-card card-active">
            <div class="stat-card-value">{{ $totalLedgerEntries }}</div>
            <div class="stat-card-label">Ledger Entries</div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section" style="margin-top: 40px; margin-bottom: 40px;">
        <div class="charts-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
            <!-- Monthly Payments Chart -->
            <div class="chart-card" style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                <h3 style="color: #333; font-size: 18px; font-weight: 600; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">Monthly Payments Trend</h3>
                <canvas id="monthlyPaymentsChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Employee Status Distribution -->
            <div class="chart-card" style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                <h3 style="color: #333; font-size: 18px; font-weight: 600; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">Employee Status</h3>
                <canvas id="employeeStatusChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Payment Status Distribution -->
            <div class="chart-card" style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                <h3 style="color: #333; font-size: 18px; font-weight: 600; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">Payment Status</h3>
                <canvas id="paymentStatusChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Top Employees Chart -->
            <div class="chart-card" style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                <h3 style="color: #333; font-size: 18px; font-weight: 600; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">Top Employees (Last 30 Days)</h3>
                <canvas id="topEmployeesChart" style="max-height: 300px;"></canvas>
            </div>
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

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Monthly Payments Trend Chart
    const monthlyPaymentsCtx = document.getElementById('monthlyPaymentsChart');
    if (monthlyPaymentsCtx) {
        new Chart(monthlyPaymentsCtx, {
            type: 'line',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Payment Amount (Rs.)',
                    data: @json($monthlyPayments),
                    borderColor: '#45c8f4',
                    backgroundColor: 'rgba(69, 200, 244, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#45c8f4',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rs. ' + context.parsed.y.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rs. ' + value.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                            }
                        }
                    }
                }
            }
        });
    }

    // Employee Status Distribution Chart
    const employeeStatusCtx = document.getElementById('employeeStatusChart');
    if (employeeStatusCtx) {
        new Chart(employeeStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Inactive'],
                datasets: [{
                    data: [{{ $employeeStatusData['active'] }}, {{ $employeeStatusData['inactive'] }}],
                    backgroundColor: ['#45c8f4', '#211955'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Payment Status Distribution Chart
    const paymentStatusCtx = document.getElementById('paymentStatusChart');
    if (paymentStatusCtx) {
        new Chart(paymentStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [{{ $paymentStatusData['completed'] }}, {{ $paymentStatusData['pending'] }}, {{ $paymentStatusData['cancelled'] }}],
                    backgroundColor: ['#211955', '#f59e0b', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Top Employees Chart
    const topEmployeesCtx = document.getElementById('topEmployeesChart');
    if (topEmployeesCtx) {
        const topEmployeesData = @json($topEmployees);
        const employeeNames = topEmployeesData.map(item => item.employee ? item.employee.name : 'N/A');
        const employeeAmounts = topEmployeesData.map(item => parseFloat(item.total_amount || 0));

        new Chart(topEmployeesCtx, {
            type: 'bar',
            data: {
                labels: employeeNames,
                datasets: [{
                    label: 'Payment Amount (Rs.)',
                    data: employeeAmounts,
                    backgroundColor: '#45c8f4',
                    borderColor: '#211955',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rs. ' + context.parsed.x.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rs. ' + value.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
