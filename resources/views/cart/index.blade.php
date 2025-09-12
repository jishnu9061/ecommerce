<x-app-layout>
    <div class="container py-4">
        <h2>Your Cart</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (!empty($cart))
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>${{ number_format($item['price'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                        class="form-control w-25 me-2">
                                    <button class="btn btn-primary btn-sm">Update</button>
                                </form>
                            </td>
                            <td>${{ number_format($item['subtotal'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4 class="mt-3">Total: ${{ number_format($total, 2) }}</h4>

            <form action="{{ route('cart.clear') }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="btn btn-warning">Clear Cart</button>
            </form>

            <a href="{{ route('orders.checkout') }}" class="btn btn-success mt-3">Checkout</a>
        @else
            <p>Your cart is empty.</p>
        @endif
    </div>
</x-app-layout>
