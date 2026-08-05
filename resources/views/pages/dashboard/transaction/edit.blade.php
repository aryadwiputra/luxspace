<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaction &rsaquo; {{ $item->name }} &rsaquo; Edit</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('dashboard.transaction.update', $item) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="PENDING" {{ $item->status->value === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                <option value="SUCCESS" {{ $item->status->value === 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                                <option value="CANCELLED" {{ $item->status->value === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                                <option value="FAILED" {{ $item->status->value === 'FAILED' ? 'selected' : '' }}>FAILED</option>
                                <option value="SHIPPING" {{ $item->status->value === 'SHIPPING' ? 'selected' : '' }}>SHIPPING</option>
                                <option value="SHIPPED" {{ $item->status->value === 'SHIPPED' ? 'selected' : '' }}>SHIPPED</option>
                            </select>
                        </div>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
