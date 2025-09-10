<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add Product</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-4 bg-white p-6 rounded shadow">
                @csrf
                <div>
                    <label class="block font-medium">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label class="block font-medium">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug') }}"
                        class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label class="block font-medium">Description</label>
                    <textarea name="description" class="mt-1 block w-full border-gray-300 rounded shadow-sm">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="block font-medium">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                        class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label class="block font-medium">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock') }}"
                        class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label class="block font-medium">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}"
                        class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label class="block font-medium">Image</label>
                    <input type="file" name="image" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                </div>
                <br>
                <button type="submit" class="btn btn-danger btn-lg">
                    Save
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
