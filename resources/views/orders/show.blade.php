<x-app-layout>
    <div class="container py-4">
        <h2>Order {{ $order->order_number }}</h2>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>
        <p><strong>Ordered At:</strong> {{ $order->ordered_at->format('Y-m-d H:i') }}</p>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->title }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('orders.invoice', $order) }}" class="btn btn-success mt-3">Download Invoice PDF</a>
    </div>
</x-app-layout>
