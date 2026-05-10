<?php

namespace App\Http\Controllers;

use App\Models\customer;
use App\Models\customer_payment;
use App\Models\order;
use App\Models\payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = payment::with(['customer', 'order', 'customer_payments'])->latest()->get();
        $customers = customer::all();
        $orders = order::with('customer')->get();

        foreach ($payments as $payment) {
            $amountPaid = $payment->customer_payments->sum('amount_paid');
            $orderTotal = $payment->order ? $payment->order->total_cost : 0;
            $payment->amount_paid_total = $amountPaid;
            $payment->remaining_balance = max(0, $orderTotal - $amountPaid);
        }

        return view('payment', compact('payments', 'customers', 'orders'));
    }

    public function store()
    {
        $order = order::findOrFail(request('order_id'));
        $amountPaid = (float) request('amount_paid');
        $status = request('status', $amountPaid <= 0 ? 'unpaid' : ($amountPaid < $order->total_cost ? 'partial' : 'paid'));

        $payment = payment::create([
            'customer_id' => request('customer_id'),
            'order_id' => $order->id,
            'status' => $status,
        ]);

        customer_payment::create([
            'customer_id' => request('customer_id'),
            'payment_id' => $payment->id,
            'amount_paid' => $amountPaid,
        ]);

        return redirect()->route('payments.index')->with('Success', 'Payment created successfully.');
    }

    public function edit($id)
    {
        $payment = payment::with(['customer', 'order', 'customer_payments'])->findOrFail($id);
        $customers = customer::all();
        $orders = order::with('customer')->get();

        $payment->amount_paid_total = $payment->customer_payments->sum('amount_paid');
        $payment->remaining_balance = max(0, ($payment->order ? $payment->order->total_cost : 0) - $payment->amount_paid_total);

        return view('payment-edit', compact('payment', 'customers', 'orders'));
    }

    public function update($id)
    {
        $payment = payment::findOrFail($id);

        $order = order::findOrFail(request('order_id'));
        $amountPaid = (float) request('amount_paid');
        $status = request('status', $amountPaid <= 0 ? 'unpaid' : ($amountPaid < $order->total_cost ? 'partial' : 'paid'));

        $payment->update([
            'customer_id' => request('customer_id'),
            'order_id' => $order->id,
            'status' => $status,
        ]);

        customer_payment::where('payment_id', $payment->id)->delete();
        customer_payment::create([
            'customer_id' => request('customer_id'),
            'payment_id' => $payment->id,
            'amount_paid' => $amountPaid,
        ]);

        return redirect()->route('payments.index')->with('Success', 'Payment updated successfully.');
    }

    public function destroy($id)
    {
        $payment = payment::findOrFail($id);
        $payment->delete();
        return redirect()->route('payments.index')->with('Success', 'Payment deleted successfully.');
    }
}
