@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6 p-4 bg-white rounded-xl shadow-lg relative">
    <!-- Top-right Show Sales Button -->
    <a href="{{ route('sales.index') }}" class="absolute top-4 right-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
        Show Sales
    </a>
    <h3 class="text-lg font-bold mb-4">Create Sale</h3>

    <div id="alert" class="hidden mb-4"></div>

    <form id="saleForm">
        @csrf

        <div class="mb-3">
            <label class="block mb-1 font-semibold">Customer</label>
            <select name="user_id" class="border p-2 w-full" required>
                <option value="">--Select Customer--</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="block mb-1 font-semibold">Date</label>
            <input type="date" name="sale_date" class="border p-2 w-full" required>
        </div>

        <table class="table-auto w-full border mb-3" id="itemTable">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Product</th>
                    <th class="border p-2">Qty</th>
                    <th class="border p-2">Price</th>
                    <th class="border p-2">Discount</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border p-2">
                        <select name="items[0][product_id]" class="product border p-1 w-full" required>
                            <option value="">--Select Product--</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="border p-2">
                        <input type="number" name="items[0][quantity]" value="1" class="border p-1 w-full qty" required>
                    </td>
                    <td class="border p-2">
                        <input type="text" name="items[0][price]" value="0" class="border p-1 w-full price" required>
                    </td>
                    <td class="border p-2">
                        <input type="text" name="items[0][discount]" value="0" class="border p-1 w-full">
                    </td>
                    <td class="border p-2 text-center">
                        <button type="button" class="remove bg-red-500 text-white px-2 py-1 rounded">x</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <button type="button" id="addRow" class="bg-blue-500 text-white px-3 py-1 rounded mb-3">+ Add Item</button>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
let products = @json($products);

$(document).ready(function(){
    let rowIndex = 1;

    function addRow(){
        let row = `<tr>
            <td class="border p-2">
                <select name="items[${rowIndex}][product_id]" class="product border p-1 w-full" required>
                    <option value="">--Select Product--</option>
                    ${products.map(p => `<option value="${p.id}" data-price="${p.price}">${p.name}</option>`).join('')}
                </select>
            </td>
            <td class="border p-2">
                <input type="number" name="items[${rowIndex}][quantity]" value="1" class="border p-1 w-full qty" required>
            </td>
            <td class="border p-2">
                <input type="text" name="items[${rowIndex}][price]" value="0" class="border p-1 w-full price" required>
            </td>
            <td class="border p-2">
                <input type="text" name="items[${rowIndex}][discount]" value="0" class="border p-1 w-full">
            </td>
            <td class="border p-2 text-center">
                <button type="button" class="remove bg-red-500 text-white px-2 py-1 rounded">x</button>
            </td>
        </tr>`;
        $('#itemTable tbody').append(row);
        rowIndex++;
    }

    $('#addRow').click(addRow);

    $(document).on('change','.product', function(){
        let price = $(this).find(':selected').data('price') || 0;
        $(this).closest('tr').find('.price').val(price);
    });

    $(document).on('click','.remove', function(){
        $(this).closest('tr').remove();
    });

   
    $('#saleForm').submit(function(e){
        e.preventDefault();
        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('sales.store') }}",
            method: "POST",
            data: formData,
            success: function(res){
                $('#alert').removeClass('hidden').addClass('bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded').html('Sale created successfully!');
                $('#saleForm')[0].reset();
                $('#itemTable tbody').html(`<tr>
                    <td class="border p-2">
                        <select name="items[0][product_id]" class="product border p-1 w-full" required>
                            <option value="">--Select Product--</option>
                            ${products.map(p => `<option value="${p.id}" data-price="${p.price}">${p.name}</option>`).join('')}
                        </select>
                    </td>
                    <td class="border p-2">
                        <input type="number" name="items[0][quantity]" value="1" class="border p-1 w-full qty" required>
                    </td>
                    <td class="border p-2">
                        <input type="text" name="items[0][price]" value="0" class="border p-1 w-full price" required>
                    </td>
                    <td class="border p-2">
                        <input type="text" name="items[0][discount]" value="0" class="border p-1 w-full">
                    </td>
                    <td class="border p-2 text-center">
                        <button type="button" class="remove bg-red-500 text-white px-2 py-1 rounded">x</button>
                    </td>
                </tr>`);
            },
            error: function(err){
                let errors = err.responseJSON.errors;
                let html = '<ul>';
                $.each(errors, function(k,v){
                    html += `<li>${v}</li>`;
                });
                html += '</ul>';
                $('#alert').removeClass('hidden').addClass('bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded').html(html);
            }
        });
    });
});
</script>
@endpush
