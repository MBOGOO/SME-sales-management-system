<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerGroupController extends Controller
{
    public function index()
    {
        return view('customer_groups.index');
    }

    public function create()
    {
        return view('customer_groups.create');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Customer group created');
    }

    public function edit($id)
    {
        return view('customer_groups.edit');
    }

    public function update(Request $request, $id)
    {
        return back()->with('success', 'Customer group updated');
    }

    public function destroy($id)
    {
        return back()->with('success', 'Customer group deleted');
    }
}
