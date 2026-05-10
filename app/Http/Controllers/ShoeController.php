<?php

namespace App\Http\Controllers;

use App\Models\shoe;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = shoe::all();
        return view('shoe', compact('shoes'));
    }

    public function store()
    {
        shoe::create([
            'shoe_name' => request('shoe_name'),
            'brand' => request('brand'),
            'category' => request('category'),
            'size' => request('size'),
            'color' => request('color'),
            'stock_quantity' => request('stock_quantity'),
            'price' => request('price'),
            'description' => request('description'),
        ]);

        return redirect()->route('shoes.index')->with('Success', 'Shoe created successfully.');
    }

    public function edit($id)
    {
        $shoe = shoe::findOrFail($id);
        return view('shoe-edit', compact('shoe'));
    }

    public function update($id)
    {
        $shoe = shoe::findOrFail($id);
        $shoe->update([
            'shoe_name' => request('shoe_name'),
            'brand' => request('brand'),
            'category' => request('category'),
            'size' => request('size'),
            'color' => request('color'),
            'stock_quantity' => request('stock_quantity'),
            'price' => request('price'),
            'description' => request('description'),
        ]);

        return redirect()->route('shoes.index')->with('Success', 'Shoe updated successfully.');
    }

    public function destroy($id)
    {
        $shoe = shoe::findOrFail($id);
        $shoe->delete();
        return redirect()->route('shoes.index')->with('Success', 'Shoe deleted successfully.');
    }
}
