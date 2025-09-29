@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4" x-data="{ open: false, sale: {} }">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h3 class="text-2xl font-bold mb-3 md:mb-0">Sales List</h3>
        <a href="{{ route('sales.trash') }}" class="bg-gray-700 text-white px-5 py-2 rounded hover:bg-gray-800 shadow-md">Trash</a>
    </div>

    <!-- Add Sale Button -->
    <a href="{{ route('sales.create') }}" class="bg-green-500 text-white px-5 py-2 rounded hover:bg-green-600 shadow-md mb-4 inline-block">Add New Sale</a>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('sales.index') }}" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block mb-1 font-semibold text-gray-700">Customer</label>
            <input type="text" name="customer" value="{{ request('customer') }}" class="border p-2 w-full rounded-md focus:ring-2 focus:ring-blue-300">
        </div>
        <div>
            <label class="block mb-1 font-semibold text-gray-700">Product</label>
            <input type="text" name="product" value="{{ request('product') }}" class="border p-2 w-full rounded-md focus:ring-2 focus:ring-blue-300">
        </div>
        <div>
            <label class="block mb-1 font-semibold text-gray-700">From Date</label>
            <input type="date" name="from" value="{{ request('from') }}" class="border p-2 w-full rounded-md focus:ring-2 focus:ring-blue-300">
        </div>
        <div>
            <label class="block mb-1 font-semibold text-gray-700">To Date</label>
            <input type="date" name="to" value="{{ request('to') }}" class="border p-2 w-full rounded-md focus:ring-2 focus:ring-blue-300">
        </div>
        <div class="md:col-span-4">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 shadow-md mt-2">Filter</button>
            <a href="{{ route('sales.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 shadow-md mt-2 ml-2">Reset</a>
        </div>
    </form>

    <!-- Sales Table -->
    <div class="overflow-x-auto">
        <table class="table-auto w-full border-collapse border border-gray-300 shadow-md">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border p-3">Customer</th>
                    <th class="border p-3">Date</th>
                    <th class="border p-3">Total (BDT)</th>
                    <th class="border p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr class="hover:bg-gray-50">
                    <td class="border p-3">{{ $sale->customer->name ?? 'N/A' }}</td>
                    <td class="border p-3">{{ $sale->sale_date }}</td>
                    <td class="border p-3 font-semibold">{{ number_format($sale->total, 2) }}</td>
                    <td class="border p-3 flex gap-2">
                        <!-- View Button -->
                        <button
                            @click="open = true; sale = {{ $sale->load('items.product')->toJson() }}"
                            class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 shadow-md">
                            View
                        </button>

                        <!-- Delete Button -->
                        <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 shadow-md">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $sales->appends(request()->query())->links() }}
    </div>

    <!-- Modal -->
    <div x-show="open" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full md:w-2/3 lg:w-1/2 p-6 relative">
            <!-- Close Button -->
            <button @click="open = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>

            <!-- Sale Details -->
            <h2 class="text-2xl font-bold mb-4 border-b pb-2">Sale Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <p><strong>Customer:</strong> <span x-text="sale.customer.name"></span></p>
                <p><strong>Date:</strong> <span x-text="sale.sale_date"></span></p>
                <p><strong>Total:</strong> <span class="font-semibold" x-text="parseFloat(sale.total).toFixed(2) + ' BDT'"></span></p>
            </div>

            <h3 class="text-xl font-semibold mt-4 mb-2 border-b pb-1">Items</h3>
            <div class="overflow-x-auto">
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Product</th>
                            <th class="border p-2">Quantity</th>
                            <th class="border p-2">Price (BDT)</th>
                            <th class="border p-2">Discount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="item in sale.items" :key="item.id">
                            <tr class="hover:bg-gray-50">
                                <td class="border p-2" x-text="item.product.name"></td>
                                <td class="border p-2" x-text="item.quantity"></td>
                                <td class="border p-2" x-text="parseFloat(item.price).toFixed(2)"></td>
                                <td class="border p-2" x-text="parseFloat(item.discount).toFixed(2) + '%'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- AlpineJS -->
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
