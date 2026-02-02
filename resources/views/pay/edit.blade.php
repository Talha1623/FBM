@extends('layouts.sidebar')

@section('title', 'Edit Payment')
@section('page-title', 'Edit Payment')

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
        <a href="{{ route('pay.index') }}" class="btn-back">← Back</a>
        <h2 style="color: #333; font-size: 24px; margin: 0;">Edit Payment</h2>
    </div>

    <form method="POST" action="{{ route('pay.update', $payment) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="employee_id">Employee <span style="color: #ef4444;">*</span></label>
            <select id="employee_id" name="employee_id" required>
                <option value="">Select Employee</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ old('employee_id', $payment->employee_id) == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->email }})
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="payment_type">Payment Type <span style="color: #ef4444;">*</span></label>
            <select id="payment_type" name="payment_type" required onchange="togglePaymentType()">
                <option value="monthly" {{ old('payment_type', $payment->payment_type ?? 'monthly') == 'monthly' ? 'selected' : '' }}>Monthly Salary</option>
                <option value="daily" {{ old('payment_type', $payment->payment_type) == 'daily' ? 'selected' : '' }}>Daily Salary</option>
            </select>
            @error('payment_type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Daily Payment Fields -->
        <div id="daily-payment-fields" style="display: {{ old('payment_type', $payment->payment_type) == 'daily' ? 'block' : 'none' }};">
            <div class="form-row">
                <div class="form-group">
                    <label for="from_date">From Date</label>
                    <input type="date" id="from_date" name="from_date" value="{{ old('from_date', $payment->from_date ? $payment->from_date->format('Y-m-d') : '') }}" onchange="calculateDailyAmount()">
                    @error('from_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="to_date">To Date</label>
                    <input type="date" id="to_date" name="to_date" value="{{ old('to_date', $payment->to_date ? $payment->to_date->format('Y-m-d') : '') }}" onchange="calculateDailyAmount()">
                    @error('to_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="days_worked">Days Worked</label>
                    <input type="number" id="days_worked" name="days_worked" min="1" step="1" value="{{ old('days_worked', $payment->days_worked) }}" placeholder="Enter days" onchange="calculateDailyAmount()">
                    @error('days_worked')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="daily_rate_input">Daily Rate (Rs.)</label>
                    <input type="number" id="daily_rate_input" name="daily_rate" step="0.01" min="0" value="{{ old('daily_rate', $payment->daily_rate) }}" placeholder="Daily rate" onchange="calculateDailyAmount()">
                    @error('daily_rate')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="amount">Amount (Rs.) <span style="color: #ef4444;">*</span></label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" required value="{{ old('amount', $payment->amount) }}" placeholder="50000">
                @error('amount')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="payment_date">Payment Date <span style="color: #ef4444;">*</span></label>
                <input type="date" id="payment_date" name="payment_date" required value="{{ old('payment_date', $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '') }}">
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
                    <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="bank_transfer" {{ old('payment_method', $payment->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="cheque" {{ old('payment_method', $payment->payment_method) == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="online" {{ old('payment_method', $payment->payment_method) == 'online' ? 'selected' : '' }}>Online</option>
                </select>
                @error('payment_method')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="completed" {{ old('status', $payment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ old('status', $payment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="reference_number">Reference Number</label>
            <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number', $payment->reference_number) }}" placeholder="Transaction/Cheque number">
            @error('reference_number')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Payment description or notes">{{ old('description', $payment->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 12px; margin-top: 30px;">
            <button type="submit" class="btn-submit">Update Payment</button>
            <a href="{{ route('pay.index') }}" class="btn-back">Cancel</a>
        </div>
    </form>
</div>

<script>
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
    
    // Payment data for editing
    const paymentData = {
        product_id: {{ $payment->product_id ?? 'null' }},
        quantity: {{ $payment->quantity ?? 0 }},
        amount: {{ $payment->amount ?? 0 }}
    };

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
                
                // Get existing values if editing
                const existingQuantity = (paymentData.product_id == productId && paymentData.quantity) ? paymentData.quantity : 0;
                const existingAmount = (paymentData.product_id == productId && paymentData.amount) ? paymentData.amount : 0;
                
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
                                'value="' + (existingQuantity || '') + '" ' +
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
                                'value="' + (existingAmount || '') + '" ' +
                                'style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #f9fafb;">' +
                        '</div>' +
                    '</div>';
                
                calculationContainer.appendChild(productDiv);
                selectedProducts[productId] = {
                    price: parseFloat(product.price || 0),
                    quantity: existingQuantity || 0,
                    amount: existingAmount || 0
                };
                
                // Calculate if existing values
                if (existingQuantity > 0) {
                    calculateProductAmount(productId);
                }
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
        const form = document.querySelector('form');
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
        
        // Initialize selected products on page load
        const checkedBoxes = document.querySelectorAll('input[name="products[]"]:checked');
        checkedBoxes.forEach(checkbox => {
            toggleProductCalculation(parseInt(checkbox.value));
        });
    });
</script>
@endsection

