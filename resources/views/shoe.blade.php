<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shoes Menu') }}
        </h2>
    </x-slot>

    <div class="flex p-6 m-10 gap-6">
        <div class="flex-3 rounded-lg bg-white p-6 shadow-sm">
            <h1 class="font-bold text-lg" id="formTitle">Add Shoe</h1>
            <form method="POST" action="{{ route('shoes.store')}}" class="space-y-4" data-store-action="{{route('shoes.store')}}">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" id="shoeId" name="shoeId" />

                <div>
                    <x-input-label>Shoe Name:</x-input-label>
                    <x-text-input id="name" name="shoe_name" type="text" class="mt-1 block w-full" :value="old('shoe_name')" required/>
                </div>

                <div>
                    <x-input-label>Brand:</x-input-label>
                    <x-text-input id="brand" name="brand" type="text" class="mt-1 block w-full" :value="old('brand')" required/>
                </div>

                <div>
                    <x-input-label>Category:</x-input-label>
                    <x-text-input id="category" name="category" type="text" class="block mt-1 w-full" :value="old('category')" required/>
                </div>

                <div>
                    <x-input-label>Size:</x-input-label>
                    <x-text-input id="size" name="size" type="number" step="0.5" class="mt-1 block w-full" :value="old('size')" required/>
                </div>

                <div>
                    <x-input-label>Color:</x-input-label>
                    <x-text-input id="color" name="color" type="text" class="mt-1 block w-full" :value="old('color')" required/>
                </div>

                <div>
                    <x-input-label>Stock Quantity:</x-input-label>
                    <x-text-input id="stock_quantity" name="stock_quantity" type="number" min="0" class="mt-1 block w-full" :value="old('stock_quantity')" required />
                </div>

                <div>
                    <x-input-label>Price:</x-input-label>
                    <x-text-input id="price" name="price" type="number" class="mt-1 block w-full" :value="old('price')" required />
                </div>
                
                <div>
                    <x-input-label>Description:</x-input-label>
                    <textarea id="description" name="description" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>{{ old('description') }}</textarea>
                </div> 

                <div class="flex justify-end">
                    <x-primary-button>
                        {{__('Save Shoe')}}
                    </x-primary-button>
                </div>  
            </form> 
        </div>

        <div class="flex-1 rounded-lg bg-white p-6 shadow-sm">
            <h1 class="font-bold text-lg mb-4">Shoe List</h1>
            <table class="mt-4 w-full border-collapse">
                <thead>
                    <tr>
                        <th class="border-b px-4 py-2 text-center">Name</th>
                        <th class="border-b px-4 py-2 text-center">Brand</th>
                        <th class="border-b px-4 py-2 text-center">Category</th>
                        <th class="border-b px-4 py-2 text-center">Size</th>
                        <th class="border-b px-4 py-2 text-center">Color</th>
                        <th class="border-b px-4 py-2 text-center">Stock</th>
                        <th class="border-b px-4 py-2 text-center">Price</th>
                        <th class="border-b px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="shoeTableBody">
                    @foreach ($shoes as $s)
                        <tr>
                            <td class="border-b px-4 py-2 text-center">{{ $s->shoe_name }}</td>
                            <td class="border-b px-4 py-2 text-center">{{ $s->brand }}</td>
                            <td class="border-b px-4 py-2 text-center">{{ $s->category }}</td>
                            <td class="border-b px-4 py-2 text-center">{{ $s->size }}</td>
                            <td class="border-b px-4 py-2 text-center">{{ $s->color }}</td>
                            <td class="border-b px-4 py-2 text-center">{{ $s->stock_quantity }}</td>
                            <td class="border-b px-4 py-2 text-center">${{ number_format($s->price, 2) }}</td>
                            <td class="border-b px-4 py-2 text-center">
                                <a href="{{route('shoes.edit', $s->id)}}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                <a href="{{route('shoes.destroy', $s->id)}}" class="text-red-600 hover:text-red-900 ml-4">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
        
</x-app-layout> 