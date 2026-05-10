<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Management') }}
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
                    <h3 class="text-lg font-semibold text-gray-900">Create Order</h3>
                    <p class="text-sm text-gray-600">Select a customer, shoes, and quantities. The total is saved automatically.</p>
                </div>

                <div class="p-6">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Customer</label>
                                <select name="customer_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            {{ $customer->first_name }} {{ $customer->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="pending">Pending</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">Order Items</h4>
                                <button type="button" id="add-order-item" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                    Add Item
                                </button>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Shoe</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Quantity</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="order-items" class="divide-y divide-gray-200 bg-white">
                                        <tr class="order-item-row">
                                            <td class="px-4 py-3">
                                                <select name="shoe_id[]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                                    <option value="">Select shoe</option>
                                                    @foreach($shoes as $shoe)
                                                        <option value="{{ $shoe->id }}">
                                                            {{ $shoe->shoe_name }} - {{ $shoe->brand }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" name="quantity[]" min="1" value="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                            </td>
                                            <td class="px-4 py-3">
                                                <button type="button" class="remove-order-item rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                                                    Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="rounded-md bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800">
                                Save Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Order List</h3>
                    <p class="text-sm text-gray-600">Customer, products, quantity, status, and total cost summary.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Items</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Total Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($orders as $order)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $order->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $order->order_items->map(function ($item) {
                                            return $item->shoe ? $item->shoe->shoe_name . ' x ' . $item->quantity : 'Unknown item';
                                        })->implode(', ') ?: 'No items' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($order->status) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ number_format($order->total_cost, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $order->created_at?->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div class="flex gap-2">
                                            <a href="{{ route('orders.edit', $order->id) }}" class="rounded-md bg-amber-500 px-3 py-2 text-white hover:bg-amber-600">Edit</a>
                                            <a href="{{ route('orders.destroy', $order->id) }}" onclick="return confirm('Delete this order?')" class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No orders found.</td>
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
            const itemsBody = document.getElementById('order-items');
            const addButton = document.getElementById('add-order-item');

            function bindRemoveButtons() {
                document.querySelectorAll('.remove-order-item').forEach(function (button) {
                    button.onclick = function () {
                        const rows = document.querySelectorAll('.order-item-row');
                        if (rows.length > 1) {
                            button.closest('tr').remove();
                        }
                    };
                });
            }

            addButton.addEventListener('click', function () {
                const firstRow = document.querySelector('.order-item-row');
                const newRow = firstRow.cloneNode(true);

                newRow.querySelectorAll('select').forEach(function (select) {
                    select.value = '';
                });

                newRow.querySelectorAll('input').forEach(function (input) {
                    input.value = 1;
                });

                itemsBody.appendChild(newRow);
                bindRemoveButtons();
            });

            bindRemoveButtons();
        });
    </script>
</x-app-layout>