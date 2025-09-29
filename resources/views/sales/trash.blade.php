@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-2xl font-bold">Trashed Sales</h3>
        <a href="{{ route('sales.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Back to Sales</a>
    </div>

    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">Customer</th>
                <th class="border p-2">Date</th>
                <th class="border p-2">Total</th>
                <th class="border p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td class="border p-2">{{ $sale->customer->name ?? 'N/A' }}</td>
                <td class="border p-2">{{ $sale->sale_date }}</td>
                <td class="border p-2">{{ number_format($sale->total,2) }}</td>
                <td class="border p-2">
                    <form action="{{ route('sales.restore', $sale->id) }}" method="POST">
                        @csrf
                        <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Restore</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $sales->links() }}
    </div>
</div>
@endsection
