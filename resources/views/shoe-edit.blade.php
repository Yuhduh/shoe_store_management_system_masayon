<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Shoe') }}
        </h2>
    </x-slot>

    <div class="flex p-6 m-10 gap-6">
        <div class="flex-1 rounded-lg bg-white p-6 shadow-sm">
            <h1 class="font-bold text-lg">Edit Shoe</h1>
            <form method="POST" action="{{ route('shoes.update', $shoe->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label>Shoe Name:</x-input-label>
                    <x-text-input id="shoe_name" name="shoe_name" type="text" class="mt-1 block w-full" :value="old('shoe_name', $shoe->shoe_name)" required/>
                </div>

                <div>
                    <x-input-label>Brand:</x-input-label>
                    <x-text-input id="brand" name="brand" type="text" class="mt-1 block w-full" :value="old('brand', $shoe->brand)" required/>
                </div>

                <div>
                    <x-input-label>Category:</x-input-label>
                    <x-text-input id="category" name="category" type="text" class="block mt-1 w-full" :value="old('category', $shoe->category)" required/>
                </div>

                <div>
                    <x-input-label>Size:</x-input-label>
                    <x-text-input id="size" name="size" type="number" step="0.5" class="mt-1 block w-full" :value="old('size', $shoe->size)" required/>
                </div>

                <div>
                    <x-input-label>Color:</x-input-label>
                    <x-text-input id="color" name="color" type="text" class="mt-1 block w-full" :value="old('color', $shoe->color)" required/>
                </div>

                <div>
                    <x-input-label>Stock Quantity:</x-input-label>
                    <x-text-input id="stock_quantity" name="stock_quantity" type="number" min="0" class="mt-1 block w-full" :value="old('stock_quantity', $shoe->stock_quantity)" required />
                </div>

                <div>
                    <x-input-label>Price:</x-input-label>
                    <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" :value="old('price', $shoe->price)" required />
                </div>

                <div>
                    <x-input-label>Description:</x-input-label>
                    <textarea id="description" name="description" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>{{ old('description', $shoe->description) }}</textarea>
                </div>

                <div class="flex justify-end gap-4">
                    <a href="{{ route('shoes.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Cancel</a>
                    <x-primary-button>
                        {{__('Update Shoe')}}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
        
</x-app-layout>
