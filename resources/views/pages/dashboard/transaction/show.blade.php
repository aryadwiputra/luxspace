<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaction &rsaquo; #{{ $transaction->id }} {{ $transaction->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Transaction Details</h3>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><dt class="text-sm text-gray-500">Name</dt><dd class="text-sm font-medium">{{ $transaction->name }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Email</dt><dd class="text-sm font-medium">{{ $transaction->email }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Address</dt><dd class="text-sm font-medium">{{ $transaction->address }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Phone</dt><dd class="text-sm font-medium">{{ $transaction->phone }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Courier</dt><dd class="text-sm font-medium">{{ $transaction->courier }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Payment</dt><dd class="text-sm font-medium">{{ $transaction->payment_method }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Total Price</dt><dd class="text-sm font-medium">IDR {{ number_format($transaction->total_price) }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Status</dt><dd class="text-sm font-medium">{{ $transaction->status->value }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Items</h3>
                    <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($transaction->items as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">IDR {{ number_format($item->price) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
