@extends('layouts.sidebar')

@section('title', 'Employees')
@section('page-title', 'Employees')

@section('content')
<style>
    .employees-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .btn-add-employee {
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

    .btn-add-employee:hover {
        background: #004a9f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 52, 113, 0.3);
    }

    .employees-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        border: 1px solid #e5e7eb;
    }

    .employees-table thead {
        background: #f8f9fa;
    }

    .employees-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        font-size: 14px;
    }

    .employees-table th:last-child {
        border-right: none;
    }

    .employees-table td {
        padding: 15px;
        border-bottom: 1px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        color: #666;
        font-size: 14px;
    }

    .employees-table td:last-child {
        border-right: none;
    }

    .employees-table tbody tr:hover {
        background: #f8f9fa;
    }

    .employees-table tbody tr:last-child td {
        border-bottom: none;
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

    .btn-view {
        background: transparent;
        color: #3b82f6;
    }

    .btn-view:hover {
        background: #eff6ff;
        color: #2563eb;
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

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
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

    /* Summary Cards - Compact and Colorful */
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

    .stat-card.card-active {
        background: #211955;
        color: white;
    }

    .stat-card.card-inactive {
        background: #45c8f4;
        color: white;
    }

    .stat-card.card-salary {
        background: #211955;
        color: white;
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .stat-card-icon {
        font-size: 28px;
        opacity: 0.9;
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

    /* Search and Filter Section - Enhanced */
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
        grid-template-columns: 2fr 1fr 1fr auto auto;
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

    @media (max-width: 768px) {
        .employees-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .employees-header h2 {
            font-size: 20px;
        }

        .employees-header p {
            font-size: 13px;
        }

        .btn-add-employee {
            width: 100%;
            justify-content: center;
            padding: 14px 20px;
            font-size: 14px;
        }

        .search-filter-section {
            padding: 15px;
        }

        .search-filter-row {
            grid-template-columns: 1fr;
        }

        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat-card {
            padding: 18px 20px;
        }

        .stat-card-value {
            font-size: 28px;
        }

        .stat-card-label {
            font-size: 12px;
        }

        /* Mobile Table Styles */
        .employees-table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            margin: 0;
            padding: 0;
            position: relative;
            border-radius: 12px;
        }

        .employees-table {
            min-width: 900px;
            font-size: 12px;
            width: 100%;
        }

        .employees-table th,
        .employees-table td {
            padding: 10px 8px;
            font-size: 12px;
            white-space: nowrap;
        }

        .employees-table th:first-child,
        .employees-table td:first-child {
            position: sticky;
            left: 0;
            background: white;
            z-index: 10;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            min-width: 50px;
        }

        .employees-table thead th:first-child {
            background: #f8f9fa;
            z-index: 11;
        }

        .employees-table th:last-child,
        .employees-table td:last-child {
            position: sticky;
            right: 0;
            background: white;
            z-index: 10;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
            min-width: 120px;
        }

        .employees-table thead th:last-child {
            background: #f8f9fa;
            z-index: 11;
        }

        .action-buttons {
            flex-direction: row;
            gap: 4px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-action {
            padding: 6px;
            font-size: 16px;
            min-width: auto;
            flex: 0 0 auto;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .modal-content {
            width: 95%;
            max-height: 95vh;
        }

        .modal-body {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .stats-cards {
            grid-template-columns: 1fr;
        }

        .stat-card-value {
            font-size: 24px;
        }

        .employees-table {
            min-width: 850px;
        }

        .employees-table th,
        .employees-table td {
            padding: 8px 6px;
            font-size: 11px;
        }

        .employees-header h2 {
            font-size: 18px;
        }

        .search-filter-section {
            padding: 12px;
        }

        .modal-content {
            width: 98%;
            margin: 10px;
        }
    }
</style>

<div>
    <div class="employees-header">
        <div>
            <h2 style="color: #333; font-size: 24px; margin: 0;">Employee Management</h2>
            <p style="color: #666; font-size: 14px; margin-top: 5px;">Manage your employees and their information</p>
        </div>
        <button class="btn-add-employee" onclick="openModal()">
            <span>+</span>
            <span>Add New Employee</span>
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="stats-cards">
        <div class="stat-card card-total">
            <div class="stat-card-value">{{ $totalEmployees }}</div>
            <div class="stat-card-label">Total Employees</div>
        </div>
        <div class="stat-card card-active">
            <div class="stat-card-value">{{ $activeEmployees }}</div>
            <div class="stat-card-label">Active Employees</div>
        </div>
        <div class="stat-card card-inactive">
            <div class="stat-card-value">{{ $inactiveEmployees }}</div>
            <div class="stat-card-label">Inactive Employees</div>
        </div>
        <div class="stat-card card-salary">
            <div class="stat-card-value">Rs. {{ number_format($totalSalary, 0) }}</div>
            <div class="stat-card-label">Total Salary</div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
        <form method="GET" action="{{ route('employees.index') }}" id="searchForm">
            <div class="search-filter-row">
                <div class="search-input-group">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        name="search" 
                        class="search-input" 
                        placeholder="Search by name, phone, CNIC, or position..."
                        value="{{ request('search') }}"
                    >
                </div>
                <select name="status" class="filter-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <select name="position" class="filter-select">
                    <option value="">All Positions</option>
                    @foreach($positions as $position)
                        <option value="{{ $position }}" {{ request('position') == $position ? 'selected' : '' }}>
                            {{ $position }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-filter">Filter</button>
                @if(request()->hasAny(['search', 'status', 'position']))
                    <a href="{{ route('employees.index') }}" class="btn-clear">Clear</a>
                @endif
            </div>
        </form>
    </div>

    @if($employees->count() > 0)
        <div style="margin-bottom: 15px; color: #666; font-size: 14px;">
            Showing <strong>{{ $employees->count() }}</strong> employee(s)
        </div>
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);" class="employees-table-wrapper">
            <table class="employees-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">S.No</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>CNIC / National ID</th>
                        <th>Position</th>
                        <th>Salary</th>
                        <th>Hire Date</th>
                        <th>Status</th>
                        <th style="width: 180px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $index => $employee)
                        <tr>
                            <td style="text-align: center; color: #666;">{{ $index + 1 }}</td>
                            <td><strong>{{ $employee->name }}</strong></td>
                            <td>{{ $employee->phone ?? 'N/A' }}</td>
                            <td>{{ $employee->cnic ?? 'N/A' }}</td>
                            <td>{{ $employee->position ?? 'N/A' }}</td>
                            <td>{{ $employee->salary ? 'Rs. ' . number_format($employee->salary, 2) : 'N/A' }}</td>
                            <td>{{ $employee->hire_date ? $employee->hire_date->format('d M Y') : 'N/A' }}</td>
                            <td>
                                <span class="status-badge status-{{ $employee->status }}">
                                    {{ ucfirst($employee->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn-action btn-view" title="View">
                                        👁️
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn-action btn-edit" title="Edit">
                                        ✏️
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this employee?');">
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
            <div class="empty-state-icon">👥</div>
            @if(request()->hasAny(['search', 'status', 'position']))
                <h3 style="color: #333; margin-bottom: 10px;">No Results Found</h3>
                <p style="color: #666; margin-bottom: 20px;">Try adjusting your search or filter criteria</p>
                <a href="{{ route('employees.index') }}" class="btn-clear">Clear Filters</a>
            @else
                <h3 style="color: #333; margin-bottom: 10px;">No Employees Yet</h3>
                <p style="color: #666; margin-bottom: 20px;">Get started by adding your first employee</p>
                <button class="btn-add-employee" onclick="openModal()">
                    <span>+</span>
                    <span>Add New Employee</span>
                </button>
            @endif
        </div>
    @endif
</div>

<!-- Modal -->
<div class="modal-overlay" id="employeeModal" onclick="closeModalOnOverlay(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2>Add New Employee</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('employees.store') }}" id="employeeForm">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">Full Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0300-1234567">
                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cnic">CNIC / National ID</label>
                    <input type="text" id="cnic" name="cnic" value="{{ old('cnic') }}" placeholder="12345-1234567-1" maxlength="20">
                    @error('cnic')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="position">Position</label>
                        <input type="text" id="position" name="position" value="{{ old('position') }}" placeholder="e.g., Manager, Developer">
                        @error('position')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="sections">Sections</label>
                        <input type="text" id="sections" name="sections" value="{{ old('sections') }}" placeholder="e.g., Section A, Section B">
                        @error('sections')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="hire_date">Hire Date</label>
                        <input type="date" id="hire_date" name="hire_date" value="{{ old('hire_date') }}">
                        @error('hire_date')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="shift">Shift</label>
                    <select id="shift" name="shift">
                        <option value="">Select Shift</option>
                        <option value="day" {{ old('shift') == 'day' ? 'selected' : '' }}>Day Shift</option>
                        <option value="night" {{ old('shift') == 'night' ? 'selected' : '' }}>Night Shift</option>
                    </select>
                    @error('shift')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Enter employee address">{{ old('address') }}</textarea>
                    @error('address')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-submit">Add Employee</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('employeeModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('employeeModal').classList.remove('active');
        document.body.style.overflow = 'auto';
        document.getElementById('employeeForm').reset();
    }

    function closeModalOnOverlay(event) {
        if (event.target === event.currentTarget) {
            closeModal();
        }
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // Show modal if there are validation errors
    @if($errors->any())
        openModal();
    @endif
</script>
@endsection
