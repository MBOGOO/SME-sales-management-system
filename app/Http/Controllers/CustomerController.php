<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->filter === 'debt') {
            $query->where('current_balance', '>', 0);
        }

        $customers = $query->latest()->paginate(20)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        $customer = Customer::create($data);
        AuditLog::log('created_customer', $customer);

        return redirect()->route('customers.index')
            ->with('success', 'Customer added successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['sales' => fn ($q) => $q->with('items')->latest()->limit(20)]);
        $totalPurchases = $customer->sales()->where('status', 'completed')->sum('total_amount');
        $totalOrders = $customer->sales()->where('status', 'completed')->count();

        return view('customers.show', compact('customer', 'totalPurchases', 'totalOrders'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,'.$customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'credit_limit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $customer->update($data);
        AuditLog::log('updated_customer', $customer);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->sales()->count() > 0) {
            return back()->with('error', 'Cannot delete customer with sales history.');
        }
        $customer->delete();
        AuditLog::log('deleted_customer', $customer);

        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }

    // ── Settle customer debt ───────────────────────────────────
    public function settleDebt(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,mpesa,card',
        ]);

        $amount = min($data['amount'], $customer->current_balance);
        $customer->decrement('current_balance', $amount);
        AuditLog::log('settled_debt', $customer, [], ['amount' => $amount]);

        return back()->with('success', 'Debt of KES '.number_format($amount, 2).' settled.');
    }
}
