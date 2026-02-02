@extends('layouts.sidebar')

@section('title', 'Calculations')
@section('page-title', 'Calculations')

@section('content')
<style>
    .pay-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .btn-add-payment {
        background: #003471;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-payment:hover {
        background: #004a9f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 52, 113, 0.3);
    }

    /* Summary Cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        border-radius: 10px;
        padding: 25px 28px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }


    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-card.card-total {
        background: #45c8f4;
        color: white;
    }

    .stat-card.card-amount {
        background: #211955;
        color: white;
    }

    .stat-card.card-pending {
        background: #45c8f4;
        color: white;
    }

    .stat-card.card-month {
        background: #211955;
        color: white;
    }

    .stat-card-value {
        font-size: 38px;
        font-weight: 700;
        color: white;
        margin-bottom: 8px;
        line-height: 1;
    }

    .stat-card-label {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Search and Filter Section */
    .search-filter-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
    }

    .search-filter-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
        gap: 12px;
        align-items: end;
    }

    .search-input-group {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 11px 16px 11px 42px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        outline: none;
        background: white;
    }

    .search-input:focus {
        border-color: #003471;
        box-shadow: 0 0 0 3px rgba(0, 52, 113, 0.1);
        background: #fafafa;
    }

    .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #666;
        font-size: 16px;
        pointer-events: none;
    }

    .filter-select {
        padding: 11px 14px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        background: white;
        cursor: pointer;
        transition: all 0.3s;
        outline: none;
        color: #333;
    }

    .filter-select:hover {
        border-color: #003471;
    }

    .filter-select:focus {
        border-color: #003471;
        box-shadow: 0 0 0 3px rgba(0, 52, 113, 0.1);
    }

    .btn-filter {
        padding: 11px 22px;
        background: linear-gradient(135deg, #003471 0%, #004a9f 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(0, 52, 113, 0.2);
    }

    .btn-filter:hover {
        background: linear-gradient(135deg, #004a9f 0%, #003471 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 52, 113, 0.3);
    }

    .btn-clear {
        padding: 11px 18px;
        background: #f3f4f6;
        color: #333;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        white-space: nowrap;
    }

    .btn-clear:hover {
        background: #e5e7eb;
        border-color: #d1d5db;
        transform: translateY(-1px);
    }

    /* Payments Table */
    .payments-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        border: 1px solid #e5e7eb;
    }

    .payments-table thead {
        background: #f8f9fa;
    }

    .payments-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        font-size: 14px;
    }

    .payments-table th:last-child {
        border-right: none;
    }

    .payments-table td {
        padding: 15px;
        border-bottom: 1px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        color: #666;
        font-size: 14px;
    }

    .payments-table td:last-child {
        border-right: none;
    }

    .payments-table tbody tr:hover {
        background: #f8f9fa;
    }

    .payments-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-buttons {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .btn-action {
        padding: 6px;
        border: none;
        border-radius: 6px;
        font-size: 18px;
        font-weight: normal;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #666;
    }

    .btn-action:hover {
        background: #f3f4f6;
        transform: translateY(-1px);
    }

    .btn-edit {
        background: transparent;
        color: #10b981;
    }

    .btn-edit:hover {
        background: #f0fdf4;
        color: #059669;
    }

    .btn-delete {
        background: transparent;
        color: #ef4444;
    }

    .btn-delete:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    .btn-print {
        background: transparent;
        color: #3b82f6;
    }

    .btn-print:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }

    .empty-state-icon {
        font-size: 64px;
        margin-bottom: 20px;
    }

    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        padding: 25px 30px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h2 {
        color: #333;
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 28px;
        color: #666;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s;
    }

    .modal-close:hover {
        background: #f3f4f6;
        color: #333;
    }

    .modal-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        outline: none;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #003471;
        box-shadow: 0 0 0 3px rgba(0, 52, 113, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .form-group .error {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .modal-footer {
        padding: 20px 30px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: white;
        border-radius: 0 0 12px 12px;
    }
    
    .modal-content form {
        display: flex;
        flex-direction: column;
    }
    
    .modal-content form .modal-body {
        flex: 1;
        overflow-y: auto;
    }
    
    .modal-content form .modal-footer {
        flex-shrink: 0;
    }

    .btn-cancel {
        padding: 10px 20px;
        background: #f3f4f6;
        color: #333;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
    }

    .btn-submit {
        padding: 10px 24px;
        background: #003471;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        background: #004a9f;
    }

    @media (max-width: 768px) {
        .search-filter-row {
            grid-template-columns: 1fr;
        }

        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat-card {
            padding: 20px;
        }

        .stat-card-value {
            font-size: 28px;
        }
    }
</style>

<div>
    <div class="pay-header">
        <div>
            <h2 style="color: #333; font-size: 24px; margin: 0;">Calculations</h2>
            <p style="color: #666; font-size: 14px; margin-top: 5px;">Manage employee payments and salary transactions</p>
        </div>
        <button class="btn-add-payment" onclick="openModal()">
            <span>+</span>
            <span>Add New</span>
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="stats-cards">
        <div class="stat-card card-total">
            <div class="stat-card-value">{{ $totalPayments }}</div>
            <div class="stat-card-label">Total Payments</div>
        </div>
        <div class="stat-card card-amount">
            <div class="stat-card-value">Rs. {{ number_format($totalAmount, 0) }}</div>
            <div class="stat-card-label">Total Amount</div>
        </div>
        <div class="stat-card card-pending">
            <div class="stat-card-value">{{ $pendingPayments }}</div>
            <div class="stat-card-label">Pending Payments</div>
        </div>
        <div class="stat-card card-month">
            <div class="stat-card-value">Rs. {{ number_format($thisMonthAmount, 0) }}</div>
            <div class="stat-card-label">This Month</div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
        <form method="GET" action="{{ route('pay.index') }}" id="searchForm">
            <div class="search-filter-row">
                <div class="search-input-group">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        name="search" 
                        class="search-input" 
                        placeholder="Search by employee name, email, or reference..."
                        value="{{ request('search') }}"
                    >
                </div>
                <select name="status" class="filter-select">
                    <option value="">All Status</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <select name="employee_id" class="filter-select">
                    <option value="">All Employees</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
                <input type="date" name="date_from" class="filter-select" value="{{ request('date_from') }}" placeholder="From Date">
                <button type="submit" class="btn-filter">Filter</button>
                @if(request()->hasAny(['search', 'status', 'employee_id', 'date_from', 'date_to']))
                    <a href="{{ route('pay.index') }}" class="btn-clear">Clear</a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #6ee7b7;">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fca5a5;">
            {{ session('error') }}
        </div>
    @endif

    @if($payments->count() > 0)
        <div style="margin-bottom: 15px; color: #666; font-size: 14px;">
            Showing <strong>{{ $payments->count() }}</strong> payment(s)
        </div>
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
            <table class="payments-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">S.No</th>
                        <th>Employee</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Details</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th style="width: 150px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $index => $payment)
                        <tr>
                            <td style="text-align: center; color: #666;">{{ $index + 1 }}</td>
                            <td><strong>{{ $payment->employee->name }}</strong><br><small style="color: #999;">{{ $payment->employee->email }}</small></td>
                            <td>
                                @if($payment->payment_type === 'daily')
                                    <span style="background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">Daily</span>
                                @else
                                    <span style="background: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">Monthly</span>
                                @endif
                            </td>
                            <td><strong style="color: #10b981;">Rs. {{ number_format($payment->amount, 2) }}</strong></td>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>
                            <td>
                                @if($payment->products_json && is_array($payment->products_json) && count($payment->products_json) > 0)
                                    @foreach($payment->products_json as $productItem)
                                        <small style="color: #666; display: block; margin-bottom: 3px;">
                                            <strong>{{ $productItem['product_name'] ?? 'Product' }}</strong> 
                                            ({{ number_format($productItem['quantity'] ?? 0, 2) }} {{ $productItem['product_unit'] ?? '' }}) 
                                            - Rs. {{ number_format($productItem['amount'] ?? 0, 2) }}
                                        </small>
                                    @endforeach
                                @elseif($payment->product)
                                    <small style="color: #666;">
                                        <strong>{{ $payment->product->name }}</strong> 
                                        ({{ number_format($payment->quantity ?? 0, 2) }} {{ $payment->product->unit ?? '' }}) 
                                        - Rs. {{ number_format($payment->amount ?? 0, 2) }}
                                    </small>
                                @elseif($payment->payment_type === 'daily')
                                    @if($payment->from_date && $payment->to_date)
                                        <small style="color: #666;">{{ \Carbon\Carbon::parse($payment->from_date)->format('d M') }} - {{ \Carbon\Carbon::parse($payment->to_date)->format('d M Y') }}</small><br>
                                    @endif
                                    @if($payment->days_worked)
                                        <small style="color: #666;"><strong>{{ $payment->days_worked }}</strong> day(s)</small>
                                        @if($payment->daily_rate)
                                            <br><small style="color: #999;">@ Rs. {{ number_format($payment->daily_rate, 2) }}/day</small>
                                        @endif
                                    @endif
                                @else
                                    <small style="color: #999;">Monthly Salary</small>
                                @endif
                                @if($payment->reference_number)
                                    <br><small style="color: #999;">Ref: {{ $payment->reference_number }}</small>
                                @endif
                            </td>
                            <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                            <td>
                                <span class="status-badge status-{{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('pay.print', $payment) }}" target="_blank" class="btn-action btn-print" title="Print">
                                        🖨️
                                    </a>
                                    <a href="{{ route('pay.edit', $payment) }}" class="btn-action btn-edit" title="Edit">
                                        ✏️
                                    </a>
                                    <form action="{{ route('pay.destroy', $payment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this payment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">💰</div>
            @if(request()->hasAny(['search', 'status', 'employee_id', 'date_from', 'date_to']))
                <h3 style="color: #333; margin-bottom: 10px;">No Results Found</h3>
                <p style="color: #666; margin-bottom: 20px;">Try adjusting your search or filter criteria</p>
                <a href="{{ route('pay.index') }}" class="btn-clear">Clear Filters</a>
            @else
                <h3 style="color: #333; margin-bottom: 10px;">No Payments Yet</h3>
                <p style="color: #666; margin-bottom: 20px;">Get started by adding your first payment</p>
                <button class="btn-add-payment" onclick="openModal()">
                    <span>+</span>
                    <span>Add Payment</span>
                </button>
            @endif
        </div>
    @endif
</div>

<!-- Modal -->
<div class="modal-overlay" id="paymentModal" onclick="closeModalOnOverlay(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2 id="modalTitle">Add New</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('pay.store') }}" id="paymentForm">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="employee_id">Employee <span style="color: #ef4444;">*</span></label>
                    <select id="employee_id" name="employee_id" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" 
                                data-salary="{{ $employee->salary ?? 0 }}"
                                data-daily-rate="{{ $employee->daily_rate ?? 0 }}">
                                {{ $employee->name }} ({{ $employee->email }})
                            </option>
                        @endforeach
                    </select>
                    <div id="employee-info" style="margin-top: 8px; font-size: 13px; color: #666; display: none;">
                        <span id="employee-salary-info"></span>
                        <span id="employee-daily-rate-info"></span>
                    </div>
                    @error('employee_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Products <span style="color: #ef4444;">*</span></label>
                    <div id="products-checkbox-container" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; border-radius: 6px; padding: 10px; background: #f9fafb;">
                        @foreach($products as $product)
                            <div style="display: flex; align-items: center; padding: 8px; margin-bottom: 5px; background: white; border-radius: 4px;">
                                <input type="checkbox" 
                                    id="product_{{ $product->id }}" 
                                    name="products[]" 
                                    value="{{ $product->id }}"
                                    data-price="{{ $product->price ?? 0 }}"
                                    data-unit="{{ $product->unit ?? '' }}"
                                    data-name="{{ $product->name }}"
                                    data-s-no="{{ $product->s_no ?? '' }}"
                                    onchange="toggleProductCalculation({{ $product->id }})"
                                    style="margin-right: 10px; width: 18px; height: 18px; cursor: pointer;">
                                <label for="product_{{ $product->id }}" style="margin: 0; cursor: pointer; flex: 1; font-weight: 500;">
                                    {{ $product->s_no ? $product->s_no . '. ' : '' }}{{ $product->name }} 
                                    {{ $product->unit ? '(' . $product->unit . ')' : '' }} 
                                    {{ $product->price ? '- Rs. ' . number_format($product->price, 2) : '' }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div id="product-selection-error" style="color: #ef4444; font-size: 12px; margin-top: 5px; display: none;">Please select at least one product</div>
                    @error('products')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Selected Products Calculation Section -->
                <div id="selected-products-section" style="display: none; margin-top: 20px; padding-top: 20px; border-top: 2px solid #e5e7eb;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; color: #333;">Selected Products Calculation</h3>
                    <div id="products-calculation-container"></div>
                    <div style="margin-top: 15px; padding: 12px; background: #f0f9ff; border-radius: 6px; border: 1px solid #bae6fd;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong style="font-size: 16px; color: #1e40af;">Total Amount:</strong>
                            <strong style="font-size: 18px; color: #1e40af;" id="total-amount-display">Rs. 0.00</strong>
                        </div>
                    </div>
                    <input type="hidden" id="total_amount" name="total_amount" value="0">
                </div>

                <div class="form-group">
                    <label for="payment_date">Payment Date <span style="color: #ef4444;">*</span></label>
                    <input type="date" id="payment_date" name="payment_date" required>
                    @error('payment_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_method">Payment Method</label>
                        <select id="payment_method" name="payment_method">
                            <option value="">Select Method</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cheque">Cheque</option>
                            <option value="online">Online</option>
                        </select>
                        @error('payment_method')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        @error('status')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="reference_number">Reference Number</label>
                    <input type="text" id="reference_number" name="reference_number" placeholder="Transaction/Cheque number">
                    @error('reference_number')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Payment description or notes"></textarea>
                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-submit">Save and Close</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('paymentModal').classList.add('active');
        document.body.style.overflow = 'hidden';
        document.getElementById('modalTitle').textContent = 'Add New';
        document.getElementById('formMethod').value = 'POST';
        // Reset selected products
        selectedProducts = {};
        const calculationContainer = document.getElementById('products-calculation-container');
        if (calculationContainer) calculationContainer.innerHTML = '';
        const selectedSection = document.getElementById('selected-products-section');
        if (selectedSection) selectedSection.style.display = 'none';
        // Uncheck all product checkboxes
        document.querySelectorAll('input[name="products[]"]').forEach(cb => cb.checked = false);
        document.getElementById('paymentForm').action = '{{ route('pay.store') }}';
        document.getElementById('paymentForm').reset();
    }

    function closeModal() {
        document.getElementById('paymentModal').classList.remove('active');
        document.body.style.overflow = 'auto';
        document.getElementById('paymentForm').reset();
        // Reset selected products
        selectedProducts = {};
        const calculationContainer = document.getElementById('products-calculation-container');
        if (calculationContainer) calculationContainer.innerHTML = '';
        const selectedSection = document.getElementById('selected-products-section');
        if (selectedSection) selectedSection.style.display = 'none';
        // Uncheck all product checkboxes
        document.querySelectorAll('input[name="products[]"]').forEach(cb => cb.checked = false);
    }

    function closeModalOnOverlay(event) {
        if (event.target === event.currentTarget) {
            closeModal();
        }
    }

    // Employee data storage
    const employeeData = @json($employees->keyBy('id')->map(function($emp) {
        return [
            'salary' => $emp->salary ?? 0,
            'daily_rate' => $emp->daily_rate ?? 0
        ];
    }));

    function loadEmployeeData() {
        const employeeSelect = document.getElementById('employee_id');
        const employeeId = employeeSelect.value;
        const infoDiv = document.getElementById('employee-info');
        const salaryInfo = document.getElementById('employee-salary-info');
        const dailyRateInfo = document.getElementById('employee-daily-rate-info');
        const paymentTypeSelect = document.getElementById('payment_type');
        const amountInput = document.getElementById('amount');
        
        if (employeeId && employeeData[employeeId]) {
            const data = employeeData[employeeId];
            infoDiv.style.display = 'block';
            
            // Auto-detect payment type based on employee data
            // Priority: If employee has monthly salary, use monthly. If only daily_rate, use daily.
            if (data.salary > 0) {
                // Employee has monthly salary - automatically set to monthly payment
                paymentTypeSelect.value = 'monthly';
                amountInput.value = data.salary;
                togglePaymentType();
                
                salaryInfo.textContent = `Monthly Salary: Rs. ${parseFloat(data.salary).toLocaleString()} | `;
                
                if (data.daily_rate > 0) {
                    dailyRateInfo.textContent = `Daily Rate: Rs. ${parseFloat(data.daily_rate).toLocaleString()}`;
                } else {
                    dailyRateInfo.textContent = `(Daily Rate: Rs. ${(parseFloat(data.salary) / 30).toFixed(2)})`;
                }
            } else if (data.daily_rate > 0) {
                // Employee has only daily rate (no monthly salary) - automatically set to daily payment
                paymentTypeSelect.value = 'daily';
                togglePaymentType();
                
                document.getElementById('daily_rate_input').value = data.daily_rate;
                
                salaryInfo.textContent = '';
                dailyRateInfo.textContent = `Daily Rate: Rs. ${parseFloat(data.daily_rate).toLocaleString()}`;
            } else {
                // No salary or daily rate set - default to monthly
                paymentTypeSelect.value = 'monthly';
                togglePaymentType();
                
                salaryInfo.textContent = '';
                dailyRateInfo.textContent = 'Salary & Daily Rate: Not Set';
            }
        } else {
            infoDiv.style.display = 'none';
            // Reset to monthly if no employee selected
            paymentTypeSelect.value = 'monthly';
            togglePaymentType();
        }
        
        calculateDailyAmount();
    }

    function togglePaymentType() {
        const paymentType = document.getElementById('payment_type').value;
        const dailyFields = document.getElementById('daily-payment-fields');
        const amountInput = document.getElementById('amount');
        const employeeSelect = document.getElementById('employee_id');
        
        if (paymentType === 'daily') {
            dailyFields.style.display = 'block';
            // Load daily rate data without changing payment type
            const employeeId = employeeSelect.value;
            if (employeeId && employeeData[employeeId]) {
                const data = employeeData[employeeId];
                const dailyRateInput = document.getElementById('daily_rate_input');
                const infoDiv = document.getElementById('employee-info');
                const dailyRateInfo = document.getElementById('employee-daily-rate-info');
                
                if (data.daily_rate > 0) {
                    dailyRateInput.value = data.daily_rate;
                    dailyRateInfo.textContent = `Daily Rate: Rs. ${parseFloat(data.daily_rate).toLocaleString()}`;
                } else if (data.salary > 0) {
                    const calculatedRate = (parseFloat(data.salary) / 30).toFixed(2);
                    dailyRateInput.value = calculatedRate;
                    dailyRateInfo.textContent = `(Daily Rate: Rs. ${calculatedRate})`;
                }
                infoDiv.style.display = 'block';
            }
            calculateDailyAmount();
        } else {
            dailyFields.style.display = 'none';
            // Reset daily fields
            document.getElementById('days_worked').value = '';
            document.getElementById('from_date').value = '';
            document.getElementById('to_date').value = '';
            
            // Set monthly salary if employee selected
            if (employeeSelect.value && employeeData[employeeSelect.value]) {
                const salary = employeeData[employeeSelect.value].salary;
                if (salary > 0) {
                    amountInput.value = salary;
                }
            }
        }
    }

    function calculateDailyAmount() {
        const paymentType = document.getElementById('payment_type').value;
        
        if (paymentType !== 'daily') {
            return;
        }
        
        const daysWorkedInput = document.getElementById('days_worked');
        const fromDateInput = document.getElementById('from_date');
        const toDateInput = document.getElementById('to_date');
        const dailyRateInput = document.getElementById('daily_rate_input');
        const amountInput = document.getElementById('amount');
        
        let days = 0;
        
        // Calculate days from date range if both dates are provided
        if (fromDateInput.value && toDateInput.value) {
            const fromDate = new Date(fromDateInput.value);
            const toDate = new Date(toDateInput.value);
            
            if (toDate >= fromDate) {
                const diffTime = Math.abs(toDate - fromDate);
                days = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // +1 to include both dates
                daysWorkedInput.value = days;
            }
        } else if (daysWorkedInput.value) {
            days = parseInt(daysWorkedInput.value) || 0;
        }
        
        const dailyRate = parseFloat(dailyRateInput.value) || 0;
        
        if (days > 0 && dailyRate > 0) {
            const totalAmount = days * dailyRate;
            amountInput.value = totalAmount.toFixed(2);
        } else if (days > 0) {
            amountInput.value = '';
        }
    }

    // Duplicate check removed - allow payments anytime

    // Close modal on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // Set today's date as default
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        const paymentDateInput = document.getElementById('payment_date');
        if (paymentDateInput && !paymentDateInput.value) {
            paymentDateInput.value = today;
        }
        
        // Initialize payment type
        togglePaymentType();
    });

    // Product data storage
    @php
        $productDataArray = [];
        foreach($products as $product) {
            $productDataArray[$product->id] = [
                's_no' => $product->s_no ?? null,
                'name' => $product->name,
                'price' => $product->price ?? 0,
                'unit' => $product->unit ?? ''
            ];
        }
    @endphp
    const productData = @json($productDataArray) ?? {};

    // Store selected products and their calculations
    let selectedProducts = {};

    function toggleProductCalculation(productId) {
        const checkbox = document.getElementById('product_' + productId);
        const productSection = document.getElementById('selected-products-section');
        const calculationContainer = document.getElementById('products-calculation-container');
        
        if (checkbox.checked) {
            // Add product calculation section
            if (!selectedProducts[productId]) {
                const product = productData[productId];
                const productDiv = document.createElement('div');
                productDiv.id = 'product-calc-' + productId;
                productDiv.className = 'product-calculation-item';
                productDiv.style.cssText = 'margin-bottom: 15px; padding: 15px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);';
                
                // Format price outside template literal to avoid curly brace issues
                const formattedPrice = parseFloat(product.price || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                const productName = (product.s_no ? product.s_no + '. ' : '') + product.name;
                const productUnit = product.unit || 'N/A';
                
                // Build HTML using string concatenation to avoid bracket issues in template literals
                const quantityId = 'quantity_' + productId;
                const amountId = 'amount_' + productId;
                const quantityName = 'quantities[' + productId + ']';
                const amountName = 'amounts[' + productId + ']';
                
                productDiv.innerHTML = 
                    '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">' +
                        '<div>' +
                            '<strong style="font-size: 15px; color: #1f2937;">' + productName + '</strong>' +
                            '<span style="color: #6b7280; font-size: 13px; margin-left: 8px;">(' + productUnit + ')</span>' +
                        '</div>' +
                        '<span style="color: #059669; font-weight: 600;">Price: Rs. ' + formattedPrice + '</span>' +
                    '</div>' +
                    '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">' +
                        '<div>' +
                            '<label style="display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px;">Quantity <span style="color: #ef4444;">*</span></label>' +
                            '<input type="number" ' +
                                'id="' + quantityId + '" ' +
                                'name="' + quantityName + '" ' +
                                'step="0.0001" ' +
                                'required ' +
                                'placeholder="Enter quantity" ' +
                                'onchange="calculateProductAmount(' + productId + ')" ' +
                                'style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">' +
                        '</div>' +
                        '<div>' +
                            '<label style="display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px;">Amount (Rs.)</label>' +
                            '<input type="number" ' +
                                'id="' + amountId + '" ' +
                                'name="' + amountName + '" ' +
                                'step="0.01" ' +
                                'min="0" ' +
                                'readonly ' +
                                'placeholder="Auto-calculated" ' +
                                'style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #f9fafb;">' +
                        '</div>' +
                    '</div>';
                
                calculationContainer.appendChild(productDiv);
                selectedProducts[productId] = {
                    price: parseFloat(product.price || 0),
                    quantity: 0,
                    amount: 0
                };
            }
            productSection.style.display = 'block';
        } else {
            // Remove product calculation section
            const productDiv = document.getElementById('product-calc-' + productId);
            if (productDiv) {
                productDiv.remove();
            }
            delete selectedProducts[productId];
            
            // Hide section if no products selected
            const checkedBoxes = document.querySelectorAll('input[name="products[]"]:checked');
            if (checkedBoxes.length === 0) {
                productSection.style.display = 'none';
            }
            
            updateTotalAmount();
        }
        
        // Validate at least one product is selected
        validateProductSelection();
    }

    function calculateProductAmount(productId) {
        const quantityInput = document.getElementById('quantity_' + productId);
        const amountInput = document.getElementById('amount_' + productId);
        
        if (!quantityInput || !amountInput) return;
        
        const quantity = parseFloat(quantityInput.value) || 0;
        const product = selectedProducts[productId];
        
        if (product && quantity > 0) {
            const amount = quantity * product.price;
            amountInput.value = amount.toFixed(4);
            product.quantity = quantity;
            product.amount = amount;
        } else {
            amountInput.value = '0.0000';
            if (product) {
                product.quantity = 0;
                product.amount = 0;
            }
        }
        
        updateTotalAmount();
    }

    function updateTotalAmount() {
        let total = 0;
        for (const productId in selectedProducts) {
            total += selectedProducts[productId].amount || 0;
        }
        
        const totalAmountDisplay = document.getElementById('total-amount-display');
        const totalAmountInput = document.getElementById('total_amount');
        
        if (totalAmountDisplay) {
            totalAmountDisplay.textContent = 'Rs. ' + total.toLocaleString('en-US', {minimumFractionDigits: 4, maximumFractionDigits: 4});
        }
        if (totalAmountInput) {
            totalAmountInput.value = total.toFixed(4);
        }
    }

    function validateProductSelection() {
        const checkedBoxes = document.querySelectorAll('input[name="products[]"]:checked');
        const errorDiv = document.getElementById('product-selection-error');
        
        if (checkedBoxes.length === 0) {
            if (errorDiv) errorDiv.style.display = 'block';
        } else {
            if (errorDiv) errorDiv.style.display = 'none';
        }
    }

    // Form submission validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('paymentForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const checkedBoxes = document.querySelectorAll('input[name="products[]"]:checked');
                if (checkedBoxes.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one product!');
                    document.getElementById('product-selection-error').style.display = 'block';
                    return false;
                }
                
                // Validate all selected products have quantity
                let allValid = true;
                checkedBoxes.forEach(checkbox => {
                    const productId = checkbox.value;
                    const quantityInput = document.getElementById('quantity_' + productId);
                    if (!quantityInput || !quantityInput.value || parseFloat(quantityInput.value) <= 0) {
                        allValid = false;
                    }
                });
                
                if (!allValid) {
                    e.preventDefault();
                    alert('Please enter quantity for all selected products!');
                    return false;
                }
            });
        }
    });

    // Show modal if there are validation errors
    @if($errors->any())
        openModal();
    @endif
</script>
@endsection
