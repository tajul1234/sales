@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-3 md:mb-0">Dashboard</h1>
        <div class="flex gap-2">
            <a href="{{ route('sales.index') }}" class="bg-blue-500 text-white px-5 py-2 rounded hover:bg-blue-600 shadow">View Sales</a>
            <a href="{{ route('sales.create') }}" class="bg-green-500 text-white px-5 py-2 rounded hover:bg-green-600 shadow">Add Sale</a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow flex flex-col items-center">
            <h2 class="text-lg font-semibold text-gray-700">Total Sales</h2>
            <p class="text-2xl font-bold text-blue-600 mt-2">{{ number_format($totalSales ?? 0, 2) }} BDT</p>
        </div>
        <div class="bg-white p-4 rounded shadow flex flex-col items-center">
            <h2 class="text-lg font-semibold text-gray-700">Total Customers</h2>
            <p class="text-2xl font-bold text-green-600 mt-2">{{ $totalCustomers ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow flex flex-col items-center">
            <h2 class="text-lg font-semibold text-gray-700">Products Sold</h2>
            <p class="text-2xl font-bold text-purple-600 mt-2">{{ $totalProducts ?? 0 }}</p>
        </div>
    </div>


   
</div>
@endsection
