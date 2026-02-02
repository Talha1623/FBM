<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Employee;
use App\Models\Ledger;
use App\Models\Product;
use Illuminate\Http\Request;

class PayController extends Controller
{
    /**
     * Display pay management page
     */
    public function index(Request $request)
    {
        $query = Payment::with('employee');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('reference_number', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('payment_date', 'desc')->orderBy('created_at', 'desc')->get();

        // Statistics
        $totalPayments = Payment::count();
        $totalAmount = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->count();
        $thisMonthAmount = Payment::where('status', 'completed')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $employees = Employee::where('status', 'active')->orderBy('name')->get();
        $products = Product::orderBy('s_no', 'asc')->orderBy('name')->get();

        return view('pay.index', compact('payments', 'totalPayments', 'totalAmount', 'pendingPayments', 'thisMonthAmount', 'employees', 'products'));
    }

    /**
     * Store a new payment
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'required|numeric|gt:0',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,cancelled',
            'reference_number' => 'nullable|string|max:255',
        ]);

        $employee = Employee::find($request->employee_id);
        $products = $request->products;
        $quantities = $request->quantities;
        $amounts = $request->amounts;
        
        // Prepare products data for JSON storage
        $productsData = [];
        $totalAmount = 0;
        $productNames = [];
        
        foreach ($products as $productId) {
            if (isset($quantities[$productId]) && isset($amounts[$productId])) {
                $product = Product::find($productId);
                $quantity = $quantities[$productId];
                $amount = $amounts[$productId];
                $totalAmount += $amount;
                
                $productsData[] = [
                    'product_id' => $productId,
                    'product_name' => $product->name ?? 'Product',
                    'product_unit' => $product->unit ?? '',
                    'product_price' => $product->price ?? 0,
                    'quantity' => $quantity,
                    'amount' => $amount,
                ];
                
                $productNames[] = ($product->name ?? 'Product') . ' (' . $quantity . ' ' . ($product->unit ?? '') . ')';
            }
        }

        // Create a single payment record with all products
        // Note: Laravel's 'array' cast automatically handles JSON encoding, so we pass array directly
        $payment = Payment::create([
            'employee_id' => $request->employee_id,
            'product_id' => $products[0] ?? null, // Keep first product for backward compatibility
            'quantity' => array_sum($quantities), // Total quantity
            'products_json' => $productsData, // Pass array directly, Laravel will encode it
            'amount' => $totalAmount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'description' => $request->description ?? implode(', ', $productNames),
            'status' => $request->status ?? 'completed',
            'reference_number' => $request->reference_number,
        ]);

        // Automatically create ledger entry for completed payments
        if ($payment->status === 'completed') {
            Ledger::create([
                'employee_id' => $payment->employee_id,
                'payment_id' => $payment->id,
                'entry_date' => $payment->payment_date,
                'description' => 'Payment for ' . implode(', ', $productNames) . ' - ' . $employee->name,
                'type' => 'expense',
                'amount' => $payment->amount,
                'category' => 'Product Payment',
                'reference_number' => $payment->reference_number,
                'notes' => $payment->description ?? 'Payment for products to ' . $employee->name,
            ]);
        }

        // Redirect to payment list after payment creation
        return redirect()->route('pay.index')
            ->with('success', 'Payment added successfully!');
    }

    /**
     * Show the form for editing the specified payment
     */
    public function edit(Payment $payment)
    {
        $employees = Employee::where('status', 'active')->orderBy('name')->get();
        $products = Product::orderBy('s_no', 'asc')->orderBy('name')->get();
        return view('pay.edit', compact('payment', 'employees', 'products'));
    }

    /**
     * Update a payment
     */
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'required|numeric|gt:0',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,cancelled',
            'reference_number' => 'nullable|string|max:255',
        ]);

        $employee = Employee::find($request->employee_id);
        $products = $request->products;
        $quantities = $request->quantities;
        $amounts = $request->amounts;
        
        // Prepare products data for JSON storage
        $productsData = [];
        $totalAmount = 0;
        $productNames = [];
        
        foreach ($products as $productId) {
            if (isset($quantities[$productId]) && isset($amounts[$productId])) {
                $product = Product::find($productId);
                $quantity = $quantities[$productId];
                $amount = $amounts[$productId];
                $totalAmount += $amount;
                
                $productsData[] = [
                    'product_id' => $productId,
                    'product_name' => $product->name ?? 'Product',
                    'product_unit' => $product->unit ?? '',
                    'product_price' => $product->price ?? 0,
                    'quantity' => $quantity,
                    'amount' => $amount,
                ];
                
                $productNames[] = ($product->name ?? 'Product') . ' (' . $quantity . ' ' . ($product->unit ?? '') . ')';
            }
        }

        // Delete old ledger entries
        Ledger::where('payment_id', $payment->id)->delete();
        
        // Update the payment record with all products
        $oldStatus = $payment->status;
        $payment->update([
            'employee_id' => $request->employee_id,
            'product_id' => $products[0] ?? null, // Keep first product for backward compatibility
            'quantity' => array_sum($quantities), // Total quantity
            'products_json' => $productsData, // Laravel's array cast will encode automatically
            'amount' => $totalAmount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'description' => $request->description ?? implode(', ', $productNames),
            'status' => $request->status ?? 'completed',
            'reference_number' => $request->reference_number,
        ]);

        // Automatically create ledger entry for completed payments
        if ($payment->status === 'completed') {
            Ledger::create([
                'employee_id' => $payment->employee_id,
                'payment_id' => $payment->id,
                'entry_date' => $payment->payment_date,
                'description' => 'Payment for ' . implode(', ', $productNames) . ' - ' . $employee->name,
                'type' => 'expense',
                'amount' => $payment->amount,
                'category' => 'Product Payment',
                'reference_number' => $payment->reference_number,
                'notes' => $payment->description ?? 'Payment for products to ' . $employee->name,
            ]);
        }

        return redirect()->route('pay.index')
            ->with('success', $message);
    }

    /**
     * Delete a payment
     */
    public function destroy(Payment $payment)
    {
        // Delete associated ledger entry
        Ledger::where('payment_id', $payment->id)->delete();
        
        $payment->delete();

        return redirect()->route('pay.index')
            ->with('success', 'Payment deleted successfully!');
    }

    /**
     * Print payment receipt (thermal)
     */
    public function print(Payment $payment)
    {
        $payment->load('employee', 'product');
        
        // Get products from JSON or fallback to single product
        $productsData = [];
        
        // Get products_json - accessor ensures it's always an array
        $productsJson = $payment->products_json;
        
        // Debug: Check if we have products_json data
        if (!empty($productsJson) && is_array($productsJson) && count($productsJson) > 0) {
            $productsData = $productsJson;
            $totalAmount = $payment->amount;
        } else {
            // Fallback for old records without products_json
            if ($payment->product) {
                $productsData = [[
                    'product_name' => $payment->product->name,
                    'product_unit' => $payment->product->unit ?? '',
                    'product_price' => $payment->product->price ?? 0,
                    'quantity' => $payment->quantity ?? 0,
                    'amount' => $payment->amount ?? 0,
                ]];
            }
            $totalAmount = $payment->amount;
        }
        
        return view('pay.print', compact('payment', 'productsData', 'totalAmount'));
    }
}

