@extends('layouts.sidebar')

@section('title', 'Edit Employee')
@section('page-title', 'Edit Employee')

@section('content')
<style>
    .form-container {
        max-width: 800px;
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

    .btn-back {
        background: #6b7280;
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
        margin-right: 10px;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: #4b5563;
    }

    .btn-submit {
        background: #003471;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        background: #004a9f;
        transform: translateY(-2px);
    }
</style>

<div class="form-container">
    <div style="display: flex; align-items: center; margin-bottom: 25px;">
        <a href="{{ route('employees.index') }}" class="btn-back">← Back</a>
        <h2 style="color: #333; font-size: 24px; margin: 0;">Edit Employee</h2>
    </div>

    <form method="POST" action="{{ route('employees.update', $employee) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Full Name <span style="color: #ef4444;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" placeholder="0300-1234567">
            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="cnic">CNIC / National ID</label>
            <input type="text" id="cnic" name="cnic" value="{{ old('cnic', $employee->cnic) }}" placeholder="12345-1234567-1" maxlength="20">
            @error('cnic')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" id="position" name="position" value="{{ old('position', $employee->position) }}" placeholder="e.g., Manager, Developer">
                @error('position')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="sections">Sections</label>
                <input type="text" id="sections" name="sections" value="{{ old('sections', $employee->sections) }}" placeholder="e.g., Section A, Section B">
                @error('sections')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="hire_date">Hire Date</label>
                <input type="date" id="hire_date" name="hire_date" value="{{ old('hire_date', $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}">
                @error('hire_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
                <option value="day" {{ old('shift', $employee->shift) == 'day' ? 'selected' : '' }}>Day Shift</option>
                <option value="night" {{ old('shift', $employee->shift) == 'night' ? 'selected' : '' }}>Night Shift</option>
            </select>
            @error('shift')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" placeholder="Enter employee address">{{ old('address', $employee->address) }}</textarea>
            @error('address')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 12px; margin-top: 30px;">
            <button type="submit" class="btn-submit">Update Employee</button>
            <a href="{{ route('employees.index') }}" class="btn-back">Cancel</a>
        </div>
    </form>
</div>

@endsection

