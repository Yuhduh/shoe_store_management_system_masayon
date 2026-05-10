<?php

namespace App\Http\Controllers;

use App\Models\customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = customer::latest()->get();
        return view('customer', compact('customers'));
    }

    public function store()
    {
        customer::create([
            'first_name' => request('first_name'),
            'last_name' => request('last_name'),
            'email' => request('email'),
            'phone' => request('phone'),
        ]);

        return redirect()->route('customers.index')->with('Success', 'Customer created successfully.');
    }

    public function edit($id)
    {
        $customer = customer::findOrFail($id);
        return view('customer-edit', compact('customer'));
    }

    public function update($id)
    {
        $customer = customer::findOrFail($id);
        $customer->update([
            'first_name' => request('first_name'),
            'last_name' => request('last_name'),
            'email' => request('email'),
            'phone' => request('phone'),
        ]);

        return redirect()->route('customers.index')->with('Success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('Success', 'Customer deleted successfully.');
    }
}