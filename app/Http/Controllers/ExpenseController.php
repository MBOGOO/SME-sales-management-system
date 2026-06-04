<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $categories = ExpenseCategory::all();

        $query = Expense::with(['category', 'user']);

        if ($request->month) {
            $date = Carbon::parse($request->month);
            $query->whereMonth('expense_date', $date->month)
                ->whereYear('expense_date', $date->year);
        }

        if ($request->category_id) {
            $query->where('expense_category_id', $request->category_id);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(20);

        $totalMonth = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        return view('expenses.index', [
            'expenses' => $expenses,
            'categories' => $categories,
            'totalMonth' => $totalMonth,
        ]);
    }

    public function create()
    {
        $categories = ExpenseCategory::all();

        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:customer,group,foc',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        Pricelist::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'discount' => $data['discount'] ?? 0,

            // defaults for missing DB fields
            'is_active' => 1,
            'priority' => 1,
        ]);

        return redirect()->route('pricelists.index')
            ->with('success', 'Pricelist created successfully.');
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::all();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,mpesa,card,bank_transfer',
            'receipt_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('receipt_image')) {
            if ($expense->receipt_image) {
                Storage::disk('public')->delete($expense->receipt_image);
            }
            $data['receipt_image'] = $request->file('receipt_image')->store('expenses', 'public');
        }

        $expense->update($data);
        AuditLog::log('updated_expense', $expense);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt_image) {
            Storage::disk('public')->delete($expense->receipt_image);
        }
        $expense->delete();
        AuditLog::log('deleted_expense', $expense);

        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }
}
