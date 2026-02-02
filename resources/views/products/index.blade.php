@extends('layouts.sidebar')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
<style>
    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .btn-add-product {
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

    .btn-add-product:hover {
        background: #004a9f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 52, 113, 0.3);
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        border: 1px solid #e5e7eb;
    }

    .products-table thead {
        background: #f8f9fa;
    }

    .products-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        font-size: 14px;
    }

    .products-table th:last-child {
        border-right: none;
    }

    .products-table td {
        padding: 15px;
        border-bottom: 1px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        color: #666;
        font-size: 14px;
    }

    .products-table td:last-child {
        border-right: none;
    }

    .products-table tbody tr:hover {
        background: #f8f9fa;
    }

    .products-table tbody tr:last-child td {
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
        .products-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .products-header h2 {
            font-size: 20px;
        }

        .btn-add-product {
            width: 100%;
            justify-content: center;
            padding: 14px 20px;
            font-size: 14px;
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

        .products-table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            margin: 0;
            padding: 0;
            position: relative;
            border-radius: 12px;
        }

        .products-table {
            min-width: 900px;
            font-size: 12px;
            width: 100%;
        }

        .products-table th,
        .products-table td {
            padding: 10px 8px;
            font-size: 12px;
            white-space: nowrap;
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
    }
</style>

<div>
    <div class="products-header">
        <div>
            <h2 style="color: #333; font-size: 24px; margin: 0;">Product Management</h2>
            <p style="color: #666; font-size: 14px; margin-top: 5px;">Manage your products and their information</p>
        </div>
        <button class="btn-add-product" onclick="openModal()">
            <span>+</span>
            <span>Add New Product</span>
        </button>
    </div>

    @if($products->count() > 0)
        <div style="margin-bottom: 15px; color: #666; font-size: 14px;">
            Showing <strong>{{ $products->count() }}</strong> product(s)
        </div>
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);" class="products-table-wrapper">
            <table class="products-table">
                <thead>
                    <tr>
                        <th style="width: 80px; text-align: center; font-weight: 700;">S.No</th>
                        <th>Product Name</th>
                        <th>Unit</th>
                        <th>Price (Rs.)</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th style="width: 180px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                        <tr>
                            <td style="text-align: center; color: #333; font-weight: 600;">{{ $product->s_no ?? ($index + 1) }}</td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->unit ?? 'N/A' }}</td>
                            <td>{{ $product->price ? 'Rs. ' . number_format($product->price, 2) : 'N/A' }}</td>
                            <td>{{ number_format($product->quantity, 2) }}</td>
                            <td>{{ $product->description ?? 'N/A' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn-action btn-edit" onclick="editProduct({{ $product->id }}, {{ $product->s_no ?? 'null' }}, '{{ $product->name }}', '{{ $product->unit ?? '' }}', {{ $product->price ?? 0 }}, {{ $product->quantity }}, '{{ addslashes($product->description ?? '') }}')" title="Edit">
                                        ✏️
                                    </button>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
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
            <div class="empty-state-icon">📦</div>
            <h3 style="color: #333; margin-bottom: 10px;">No Products Yet</h3>
            <p style="color: #666; margin-bottom: 20px;">Get started by adding your first product</p>
            <button class="btn-add-product" onclick="openModal()">
                <span>+</span>
                <span>Add New Product</span>
            </button>
        </div>
    @endif
</div>

<!-- Add Product Modal -->
<div class="modal-overlay" id="productModal" onclick="closeModalOnOverlay(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2>Add New Product</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('products.store') }}" id="productForm">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="s_no">S.No</label>
                        <input type="number" id="s_no" name="s_no" value="{{ old('s_no') }}" min="1" placeholder="Enter serial number">
                        @error('s_no')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Product Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g., Loader, Cement, etc.">
                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="unit">Unit</label>
                        <input type="text" id="unit" name="unit" value="{{ old('unit') }}" placeholder="e.g., kg, loader, ton, etc.">
                        @error('unit')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="price">Price (Rs.)</label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" placeholder="0.00">
                        @error('price')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 0) }}" step="0.01" min="0" placeholder="0.00">
                        @error('quantity')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Enter product description">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-submit">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal-overlay" id="editModal" onclick="closeEditModalOnOverlay(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2>Edit Product</h2>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_s_no">S.No</label>
                        <input type="number" id="edit_s_no" name="s_no" min="1">
                    </div>
                    <div class="form-group">
                        <label for="edit_name">Product Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="edit_name" name="name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_unit">Unit</label>
                        <input type="text" id="edit_unit" name="unit">
                    </div>
                    <div class="form-group">
                        <label for="edit_price">Price (Rs.)</label>
                        <input type="number" id="edit_price" name="price" step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label for="edit_quantity">Quantity</label>
                        <input type="number" id="edit_quantity" name="quantity" step="0.01" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-submit">Update Product</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('productModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('productModal').classList.remove('active');
        document.body.style.overflow = 'auto';
        document.getElementById('productForm').reset();
    }

    function closeModalOnOverlay(event) {
        if (event.target === event.currentTarget) {
            closeModal();
        }
    }

    function editProduct(id, s_no, name, unit, price, quantity, description) {
        document.getElementById('editForm').action = '/products/' + id;
        document.getElementById('edit_s_no').value = s_no || '';
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_unit').value = unit || '';
        document.getElementById('edit_price').value = price || '';
        document.getElementById('edit_quantity').value = quantity || 0;
        document.getElementById('edit_description').value = description || '';
        
        document.getElementById('editModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function closeEditModalOnOverlay(event) {
        if (event.target === event.currentTarget) {
            closeEditModal();
        }
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
            closeEditModal();
        }
    });

    // Show modal if there are validation errors
    @if($errors->any())
        openModal();
    @endif
</script>
@endsection
