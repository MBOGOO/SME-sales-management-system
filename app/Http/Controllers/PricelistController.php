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
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:customer,group,foc',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        Pricelist::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'discount' => $data['discount'] ?? 0,
        ]);

        return redirect()->route('pricelists.index')
            ->with('success', 'Pricelist created successfully.');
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
