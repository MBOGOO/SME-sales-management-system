<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use Illuminate\Http\Request;

class CustomerGroupController extends Controller
{
    public function index()
    {
        $groups = CustomerGroup::latest()->get();

        return view('customer_groups.index', compact('groups'));
    }

    public function create()
    {
        return view('customer_groups.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_discount' => 'nullable|numeric|min:0',
        ]);

        CustomerGroup::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'default_discount' => $data['default_discount'] ?? 0,
            'is_active' => $request->has('is_active'),

            // 🔥 FIX HERE
            'code' => strtoupper(substr($data['name'], 0, 3)).rand(100, 999),
        ]);

        return redirect()->route('customer-groups.index')
            ->with('success', 'Customer group created successfully.');
    }

    public function edit(CustomerGroup $customerGroup)
    {
        return view('customer_groups.edit', compact('customerGroup'));
    }

    public function update(Request $request, CustomerGroup $customerGroup)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_discount' => 'nullable|numeric|min:0',
        ]);

        $customerGroup->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'default_discount' => $data['default_discount'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('customer-groups.index')
            ->with('success', 'Customer group updated successfully.');
    }

    public function destroy(CustomerGroup $customerGroup)
    {
        $customerGroup->delete();

        return redirect()
            ->route('customer-groups.index')
            ->with('success', 'Customer group deleted.');
    }
}
