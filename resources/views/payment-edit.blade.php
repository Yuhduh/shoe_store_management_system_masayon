<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Update Payment #{{ $payment->id }}</h3>
                </div>

                <div class="p-6">
                    <form action="{{ route('payments.update', $payment->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Order</label>
                                <select id="payment-order" name="order_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    @foreach($orders as $order)
                                        <option value="{{ $order->id }}" data-total="{{ $order->total_cost }}" data-customer="{{ $order->customer_id }}" @selected($payment->order_id == $order->id)>
                                            Order #{{ $order->id }} - {{ $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'N/A' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Customer</label>
                                <select id="payment-customer" name="customer_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" @selected($payment->customer_id == $customer->id)>{{ $customer->first_name }} {{ $customer->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Amount Paid</label>
                                <input id="amount-paid" type="number" step="0.01" min="0" name="amount_paid" value="{{ $payment->amount_paid_total ?? 0 }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                                <select id="payment-status" name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="unpaid" @selected($payment->status === 'unpaid')>Unpaid</option>
                                    <option value="partial" @selected($payment->status === 'partial')>Partial</option>
                                    <option value="paid" @selected($payment->status === 'paid')>Paid</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <p class="text-sm text-gray-600">Order Total</p>
                                <p id="payment-order-total" class="text-2xl font-semibold text-gray-900">{{ number_format($payment->order ? $payment->order->total_cost : 0, 2) }}</p>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <p class="text-sm text-gray-600">Remaining Balance</p>
                                <p id="payment-remaining-balance" class="text-2xl font-semibold text-gray-900">{{ number_format($payment->remaining_balance ?? 0, 2) }}</p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('payments.index') }}" class="rounded-md border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
                            <button type="submit" class="rounded-md bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800">Update Payment</button>
                        </div>
                    </form>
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