<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        return view('offers.index');
    }

    public function create()
    {
        return view('offers.create');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Offer created');
    }

    public function edit($id)
    {
        return view('offers.edit');
    }

    public function update(Request $request, $id)
    {
        return back()->with('success', 'Offer updated');
    }

    public function destroy($id)
    {
        return back()->with('success', 'Offer deleted');
    }
}
