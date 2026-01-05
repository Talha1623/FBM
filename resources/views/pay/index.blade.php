@extends('layouts.sidebar')

@section('title', 'Pay')
@section('page-title', 'Pay')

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
        gap: 8px;
        align-items: center;
    }

    .btn-action {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-edit {
        background: #10b981;
        color: white;
    }

    .btn-edit:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .btn-delete:hover {
        background: #dc2626;
        transform: translateY(-1px);
    }

    .btn-print {
        background: #3b82f6;
        color: white;
    }

    .btn-print:hover {
        background: #2563eb;
        transform: translateY(-1px);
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
            <h2 style="color: #333; font-size: 24px; margin: 0;">Payment Management</h2>
            <p style="color: #666; font-size: 14px; margin-top: 5px;">Manage employee payments and salary transactions</p>
        </div>
        <button class="btn-add-payment" onclick="openModal()">
            <span>+</span>
            <span>Add Payment</span>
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
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th style="width: 120px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $index => $payment)
                        <tr>
                            <td style="text-align: center; color: #666;">{{ $index + 1 }}</td>
                            <td><strong>{{ $payment->employee->name }}</strong><br><small style="color: #999;">{{ $payment->employee->email }}</small></td>
                            <td><strong style="color: #10b981;">Rs. {{ number_format($payment->amount, 2) }}</strong></td>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>
                            <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                            <td>{{ $payment->reference_number ?? 'N/A' }}</td>
                            <td>
                                <span class="status-badge status-{{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('pay.print', $payment) }}" target="_blank" class="btn-action btn-print" title="Print">
                                        🖨️ Print
                                    </a>
                                    <a href="{{ route('pay.edit', $payment) }}" class="btn-action btn-edit" title="Edit">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('pay.destroy', $payment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this payment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete">
                                            🗑️ Delete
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
            <h2 id="modalTitle">Add Payment</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('pay.store') }}" id="paymentForm">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="employee_id">Employee <span style="color: #ef4444;">*</span></label>
                    <select id="employee_id" name="employee_id" required onchange="checkExistingPayment()">
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" 
                                data-has-payment="{{ in_array($employee->id, $employeesWithPayment) ? '1' : '0' }}">
                                {{ $employee->name }} ({{ $employee->email }})
                                @if(in_array($employee->id, $employeesWithPayment))
                                    - Already Paid
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <div id="payment-warning" style="display: none; margin-top: 10px; padding: 10px; background: #fef3c7; border: 1px solid #fbbf24; border-radius: 6px; color: #92400e; font-size: 13px;">
                        ⚠️ This employee already has a payment for {{ now()->format('F Y') }}. Please edit the existing payment instead.
                    </div>
                    @error('employee_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="amount">Amount (Rs.) <span style="color: #ef4444;">*</span></label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0.01" required placeholder="50000">
                        @error('amount')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_date">Payment Date <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="payment_date" name="payment_date" required>
                        @error('payment_date')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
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
                <button type="submit" class="btn-submit">Add Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('paymentModal').classList.add('active');
        document.body.style.overflow = 'hidden';
        document.getElementById('modalTitle').textContent = 'Add Payment';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('paymentForm').action = '{{ route('pay.store') }}';
        document.getElementById('paymentForm').reset();
        document.getElementById('payment-warning').style.display = 'none';
    }

    function closeModal() {
        document.getElementById('paymentModal').classList.remove('active');
        document.body.style.overflow = 'auto';
        document.getElementById('paymentForm').reset();
    }

    function closeModalOnOverlay(event) {
        if (event.target === event.currentTarget) {
            closeModal();
        }
    }

    function checkExistingPayment() {
        const employeeSelect = document.getElementById('employee_id');
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const hasPayment = selectedOption.getAttribute('data-has-payment') === '1';
        const warningDiv = document.getElementById('payment-warning');
        
        if (hasPayment && employeeSelect.value) {
            warningDiv.style.display = 'block';
        } else {
            warningDiv.style.display = 'none';
        }
    }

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
    });

    // Show modal if there are validation errors
    @if($errors->any())
        openModal();
    @endif
</script>
@endsection
