<?php

namespace App\Http\Controllers;

use App\Models\Pricelist;
use Illuminate\Http\Request;

class PricelistController extends Controller
{
    public function index()
    {
        $pricelists = Pricelist::latest()->get();

        return view('pricelists.index', compact('pricelists'));
    }

    public function create()
    {
        return view('pricelists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required', // customer, group, foc, etc
            'discount' => 'nullable|numeric',
        ]);

        Pricelist::create($request->all());

        return redirect()->route('pricelists.index')
            ->with('success', 'Pricelist created successfully');
    }

    public function edit(Pricelist $pricelist)
    {
        return view('pricelists.edit', compact('pricelist'));
    }

    public function update(Request $request, Pricelist $pricelist)
    {
        $pricelist->update($request->all());

        return redirect()->route('pricelists.index')
            ->with('success', 'Pricelist updated successfully');
    }

    public function destroy(Pricelist $pricelist)
    {
        $pricelist->delete();

        return back()->with('success', 'Pricelist deleted');
    }
}
