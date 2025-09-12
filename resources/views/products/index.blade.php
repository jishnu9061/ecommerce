<x-app-layout>
    <div class="d-flex">
        <x-sidebar />
        <div class="flex-grow-1 p-6">
            <h2 class="text-xl font-bold mb-4">Products</h2>
            @hasrole('Admin')
                <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>
            @endhasrole

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->title }}</td>
                            <td>{{ $product->slug }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if ($product->image)
                                    <img src="{{ \App\Helpers\Helper::productImageUrl($product->image) }}" width="100">
                                @else
                                    <img src="{{ asset('storage/defaults/product.png') }}" alt="Default Product"
                                        width="80">
                                @endif
                            </td>

                            <td>
                                @hasrole('Admin')
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this product?')">Delete</button>
                                    </form>
                                @endhasrole
                                @hasrole('User')
                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Add to Cart</button>
                                    </form>
                                @endhasrole
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
