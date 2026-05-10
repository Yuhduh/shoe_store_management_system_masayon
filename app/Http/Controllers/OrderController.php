<?php

namespace App\Http\Controllers;

use App\Models\customer;
use App\Models\order;
use App\Models\order_item;
use App\Models\shoe;

class OrderController extends Controller
{
    public function index()
    {
        $orders = order::with(['customer', 'order_items.shoe'])->latest()->get();
        $customers = customer::all();
        $shoes = shoe::all();

        return view('order', compact('orders', 'customers', 'shoes'));
    }

    public function store()
    {
        $customerId = request('customer_id');
        $status = request('status', 'pending');
        $shoeIds = request('shoe_id', []);
        $quantities = request('quantity', []);

        $totalCost = 0;
        $selectedItems = [];

        foreach ($shoeIds as $index => $shoeId) {
            if (!$shoeId) {
                continue;
            }

            $quantity = (int) ($quantities[$index] ?? 0);

            if ($quantity < 1) {
                continue;
            }

            $shoe = shoe::findOrFail($shoeId);
            $totalCost += $shoe->price * $quantity;
            $selectedItems[] = ['shoe_id' => $shoe->id, 'quantity' => $quantity];
        }

        $order = order::create([
            'customer_id' => $customerId,
            'status' => $status,
            'total_cost' => $totalCost,
        ]);

        foreach ($selectedItems as $selectedItem) {
            order_item::create([
                'order_id' => $order->id,
                'shoe_id' => $selectedItem['shoe_id'],
                'quantity' => $selectedItem['quantity'],
            ]);
        }

        return redirect()->route('orders.index')->with('Success', 'Order created successfully.');
    }

    public function edit($id)
    {
        $order = order::with('order_items')->findOrFail($id);
        $customers = customer::all();
        $shoes = shoe::all();

        return view('order-edit', compact('order', 'customers', 'shoes'));
    }

    public function update($id)
    {
        $order = order::findOrFail($id);
        $shoeIds = request('shoe_id', []);
        $quantities = request('quantity', []);

        order_item::where('order_id', $order->id)->delete();

        $totalCost = 0;
        $selectedItems = [];

        foreach ($shoeIds as $index => $shoeId) {
            if (!$shoeId) {
                continue;
            }

            $quantity = (int) ($quantities[$index] ?? 0);

            if ($quantity < 1) {
                continue;
            }

            $shoe = shoe::findOrFail($shoeId);
            $totalCost += $shoe->price * $quantity;
            $selectedItems[] = ['shoe_id' => $shoe->id, 'quantity' => $quantity];
        }

        $order->update([
            'customer_id' => request('customer_id'),
            'status' => request('status'),
            'total_cost' => $totalCost,
        ]);

        foreach ($selectedItems as $selectedItem) {
            order_item::create([
                'order_id' => $order->id,
                'shoe_id' => $selectedItem['shoe_id'],
                'quantity' => $selectedItem['quantity'],
            ]);
        }

        return redirect()->route('orders.index')->with('Success', 'Order updated successfully.');
    }

    public function destroy($id)
    {
        $order = order::findOrFail($id);
        $order->delete();
        return redirect()->route('orders.index')->with('Success', 'Order deleted successfully.');
    }
}
