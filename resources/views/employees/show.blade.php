@extends('layouts.sidebar')

@section('title', 'View Employee')
@section('page-title', 'View Employee')

@section('content')
<style>
    .employee-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .detail-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        border-left: 4px solid #003471;
    }

    .detail-label {
        color: #666;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        color: #333;
        font-size: 16px;
        font-weight: 600;
    }

    .btn-back {
        background: #003471;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 25px;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: #004a9f;
        transform: translateY(-2px);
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
</style>

<div>
    <a href="{{ route('employees.index') }}" class="btn-back">← Back to Employees</a>

    <div class="employee-details">
        <div class="detail-card">
            <div class="detail-label">Full Name</div>
            <div class="detail-value">{{ $employee->name }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">Email</div>
            <div class="detail-value">{{ $employee->email }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">Phone</div>
            <div class="detail-value">{{ $employee->phone ?? 'N/A' }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">CNIC / National ID</div>
            <div class="detail-value">{{ $employee->cnic ?? 'N/A' }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">Position</div>
            <div class="detail-value">{{ $employee->position ?? 'N/A' }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">Salary</div>
            <div class="detail-value">{{ $employee->salary ? 'Rs. ' . number_format($employee->salary, 2) : 'N/A' }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">Hire Date</div>
            <div class="detail-value">{{ $employee->hire_date ? $employee->hire_date->format('d M Y') : 'N/A' }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-label">Status</div>
            <div class="detail-value">
                <span class="status-badge status-{{ $employee->status }}">
                    {{ ucfirst($employee->status) }}
                </span>
            </div>
        </div>

        @if($employee->address)
            <div class="detail-card" style="grid-column: 1 / -1;">
                <div class="detail-label">Address</div>
                <div class="detail-value">{{ $employee->address }}</div>
            </div>
        @endif
    </div>
</div>
@endsection

