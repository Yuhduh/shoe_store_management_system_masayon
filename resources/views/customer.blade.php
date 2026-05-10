<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Management') }}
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
                    <h3 class="text-lg font-semibold text-gray-900">Add Customer</h3>
                    <p class="text-sm text-gray-600">Create and manage customers in a simple beginner-friendly form.</p>
                </div>

                <div class="p-6">
                    <form action="{{ route('customers.store') }}" method="POST">
                        @csrf

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">First Name</label>
                                <input type="text" name="first_name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text" name="last_name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Phone</label>
                                <input type="text" name="phone" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="rounded-md bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800">
                                Save Customer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Customer List</h3>
                    <p class="text-sm text-gray-600">View, edit, and delete customer records.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">First Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Last Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $customer->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->first_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->last_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->email }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->phone }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->created_at?->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div class="flex gap-2">
                                            <a href="{{ route('customers.edit', $customer->id) }}" class="rounded-md bg-amber-500 px-3 py-2 text-white hover:bg-amber-600">Edit</a>
                                            <a href="{{ route('customers.destroy', $customer->id) }}" onclick="return confirm('Delete this customer?')" class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No customers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
