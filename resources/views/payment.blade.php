<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('Success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('Success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Create Payment</h3>
                    <p class="text-sm text-gray-600">Link a payment to a customer order and track the remaining balance.</p>
                </div>

                <div class="p-6">
                    <form action="{{ route('payments.store') }}" method="POST">
                        @csrf

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Order</label>
                                <select id="payment-order" name="order_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select order</option>
                                    @foreach($orders as $order)
                                        <option value="{{ $order->id }}" data-total="{{ $order->total_cost }}" data-customer="{{ $order->customer_id }}">
                                            Order #{{ $order->id }} - {{ $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'N/A' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Customer</label>
                                <select id="payment-customer" name="customer_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Amount Paid</label>
                                <input id="amount-paid" type="number" step="0.01" min="0" name="amount_paid" value="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                                <select id="payment-status" name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="partial">Partial</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <p class="text-sm text-gray-600">Order Total</p>
                                <p id="payment-order-total" class="text-2xl font-semibold text-gray-900">0.00</p>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <p class="text-sm text-gray-600">Remaining Balance</p>
                                <p id="payment-remaining-balance" class="text-2xl font-semibold text-gray-900">0.00</p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="rounded-md bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800">
                                Save Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Payment History</h3>
                    <p class="text-sm text-gray-600">Track paid, partial, and unpaid transactions for each order.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Remaining</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($payments as $payment)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $payment->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $payment->customer ? $payment->customer->first_name . ' ' . $payment->customer->last_name : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $payment->order ? 'Order #' . $payment->order->id : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ number_format($payment->amount_paid_total ?? 0, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ number_format($payment->remaining_balance ?? 0, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($payment->status) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $payment->created_at?->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div class="flex gap-2">
                                            <a href="{{ route('payments.edit', $payment->id) }}" class="rounded-md bg-amber-500 px-3 py-2 text-white hover:bg-amber-600">Edit</a>
                                            <a href="{{ route('payments.destroy', $payment->id) }}" onclick="return confirm('Delete this payment?')" class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">No payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const orderSelect = document.getElementById('payment-order');
            const customerSelect = document.getElementById('payment-customer');
            const amountInput = document.getElementById('amount-paid');
            const totalLabel = document.getElementById('payment-order-total');
            const remainingLabel = document.getElementById('payment-remaining-balance');
            const statusSelect = document.getElementById('payment-status');

            function updatePaymentSummary() {
                const selectedOption = orderSelect.options[orderSelect.selectedIndex];
                const orderTotal = selectedOption ? parseFloat(selectedOption.dataset.total || '0') : 0;
                const customerId = selectedOption ? selectedOption.dataset.customer || '' : '';
                const amountPaid = parseFloat(amountInput.value || '0');
                const remaining = Math.max(0, orderTotal - amountPaid);

                totalLabel.textContent = orderTotal.toFixed(2);
                remainingLabel.textContent = remaining.toFixed(2);

                if (customerId) {
                    customerSelect.value = customerId;
                }

                if (amountPaid <= 0) {
                    statusSelect.value = 'unpaid';
                } else if (remaining > 0) {
                    statusSelect.value = 'partial';
                } else {
                    statusSelect.value = 'paid';
                }
            }

            orderSelect.addEventListener('change', updatePaymentSummary);
            amountInput.addEventListener('input', updatePaymentSummary);
            updatePaymentSummary();
        });
    </script>
</x-app-layout>