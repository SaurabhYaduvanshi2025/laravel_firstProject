<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    // 1. Saare Leads dikhana + Add Form page
    public function index()
    {
        $leads = Lead::orderBy('id', 'desc')->get();
        return view('leads', compact('leads'));
    }

    // 2. Naya Lead Add karna
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        Lead::create($request->only(['name', 'email', 'phone']));
        return redirect()->back()->with('success', 'Lead successfully add ho gaya!');
    }

    // 3. Lead Update karna
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        $lead = Lead::findOrFail($id);
        $lead->update($request->only(['name', 'email', 'phone']));

        return redirect()->back()->with('success', 'Lead update ho gaya!');
    }

    // 4. Lead Delete karna
    public function destroy($id)
    {
        Lead::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Lead delete ho gaya!');
    }
}
