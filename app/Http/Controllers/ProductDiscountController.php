<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductDiscountController extends Controller
{
    public function index()
    {
        return view('product_discounts.index');
    }

    public function create()
    {
        return view('product_discounts.create');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Discount created successfully');
    }

    public function edit($id)
    {
        return view('product_discounts.edit');
    }

    public function update(Request $request, $id)
    {
        return back()->with('success', 'Discount updated successfully');
    }

    public function destroy($id)
    {
        return back()->with('success', 'Discount deleted successfully');
    }
}
