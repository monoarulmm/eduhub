@extends('layouts.admin')

@section('title', 'Orders Management')

@section('content')
    <div class="container mx-auto py-6 px-4">
        <h3 class="text-2xl font-bold mb-4">All Orders</h3>

        <div class="overflow-x-auto bg-white rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment
                            Info</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Shipping
                            Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Action
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $order->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $order->shipping_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $order->email ?? 'N/A' }}</td>
                            <td>
                                @foreach ($order->items as $item)
                                    {{ $item->product->title ?? 'Unknown Product' }}<br>
                                @endforeach
                            </td>
                            <td>
                                @foreach ($order->items as $item)
                                    {{ $item->product->price ?? 'Unknown Price' }}<br>
                                @endforeach
                            </td>


                            <td class="px-6 py-4 text-sm text-gray-700">
                                <div>
                                    <p><strong>Number:</strong> {{ $order->payment_number ?? '-' }}</p>
                                    <p><strong>Transaction ID:</strong> {{ $order->transaction_id ?? '-' }}</p>
                                </div>
                            </td>

                            {{-- Payment Status --}}
                            <td class="px-6 py-4 text-sm">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if ($order->status == 'unpaid') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'paid') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            {{-- Shipping Status --}}
                            <td class="px-6 py-4 text-sm">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if ($order->shipping_status == 'pending') bg-gray-100 text-gray-800
                            @elseif($order->shipping_status == 'delivered') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($order->shipping_status) ?? 'Pending' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 text-center space-y-2">
                                {{-- Update Payment --}}
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                    @csrf
                                    <select name="status" class="form-select border-gray-300 rounded text-sm"
                                        onchange="this.form.submit()">
                                        <option value="unpaid" {{ $order->status == 'unpaid' ? 'selected' : '' }}>Unpaid
                                        </option>
                                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid
                                        </option>
                                    </select>
                                </form>

                                {{-- Update Shipping --}}
                                <form action="{{ route('admin.orders.updateShipping', $order->id) }}" method="POST">
                                    @csrf
                                    <select name="shipping_status" class="form-select border-gray-300 rounded text-sm"
                                        onchange="this.form.submit()">
                                        <option value="pending"
                                            {{ $order->shipping_status == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="delivered"
                                            {{ $order->shipping_status == 'delivered' ? 'selected' : '' }}>Delivered
                                        </option>
                                    </select>
                                </form>

                                {{-- Delete Order --}}
                                <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this order?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded shadow w-full">
                                        <i class="bi bi-trash3-fill me-1"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($orders->isEmpty())
                <div class="p-4 text-center text-gray-500">No orders found.</div>
            @endif
        </div>
    </div>
@endsection
