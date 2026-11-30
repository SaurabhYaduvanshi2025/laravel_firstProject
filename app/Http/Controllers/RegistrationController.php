<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Http\Requests\RegistrationRequest;

class RegistrationController extends Controller
{
    // 1. Alag Page Par Saara Data Dikhana (Read)
    public function index()
    {
        $registrations = Registration::latest()->get();
        return view('registrations.index', compact('registrations'));
    }

    // 2. Naya Form Dikhana (Create)
    public function create()
    {
        return view('registrations.create');
    }

    // 3. DB Mein Data Save Karna (Store)
    public function store(RegistrationRequest $request)
    {
        Registration::create($request->validated());
        return redirect()->route('registrations.index')->with('success', 'Data saved successfully!');
    }

    // 4. Edit Form Dikhana (Edit)
    public function edit(Registration $registration)
    {
        return view('registrations.edit', compact('registration'));
    }

    // 5. DB Mein Data Update Karna (Update)
    public function update(RegistrationRequest $request, Registration $registration)
    {
        $registration->update($request->validated());
        return redirect()->route('registrations.index')->with('success', 'Data updated successfully!');
    }

    // 6. DB Se Data Delete Karna (Delete)
    public function destroy(Registration $registration)
    {
        $registration->delete();
        return redirect()->route('registrations.index')->with('success', 'Data deleted successfully!');
    }
}