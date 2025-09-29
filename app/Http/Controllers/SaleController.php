<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{

    public function index(Request $request)
    {
        $sales = Sale::with('customer','items.product')
            ->when($request->customer,function($q,$c){
                $q->whereHas('customer',fn($qq)=>$qq->where('name','like',"%$c%"));
            })
            ->when($request->product,function($q,$p){
                $q->whereHas('items.product',fn($qq)=>$qq->where('name','like',"%$p%"));
            })
            ->when($request->from && $request->to,function($q) use($request){
                $q->whereBetween('sale_date',[$request->from,$request->to]);
            })
            ->paginate(10);




        return view('sales.index',compact('sales'));
    }

   
    public function create()
    {
        $customers = User::all();
        $products  = Product::all();
        return view('sales.create',compact('customers','products'));
    }





public function store(Request $request)
{
    $data = $request->validate([
        'user_id' => 'required|exists:users,id',
        'sale_date' => 'required|date',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|numeric|min:1',
        'items.*.price' => 'required|numeric|min:0',
        'items.*.discount' => 'nullable|numeric|min:0',
    ]);

    $total = collect($data['items'])->sum(function($item){
        return ($item['price'] * $item['quantity']) - ($item['discount'] ?? 0);
    });

    DB::transaction(function() use ($data, $total) {
        $sale = Sale::create([
            'user_id' => $data['user_id'],
            'sale_date' => $data['sale_date'],
            'total' => $total,
        ]);

        foreach($data['items'] as $item){
            $sale->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'discount' => $item['discount'] ?? 0,
            ]);
        }
    });

    return response()->json(['success' => true]);
}




     public function destroy(Sale $sale)
    {
        $sale->delete(); // Soft delete
        return redirect()->route('sales.index')->with('success','Sale deleted successfully!');
    }
    public function trash()
    {
        $sales = Sale::onlyTrashed()->paginate(10);
        return view('sales.trash',compact('sales'));
    }


    public function restore($id)
    {
        Sale::withTrashed()->findOrFail($id)->restore();
        return back()->with('msg','Sale restored!');
    }


     public function home()
    {

        $totalSales = Sale::sum('total');
        $totalCustomers = User::count();
        $totalProducts = DB::table('sale_items')->sum('quantity');

        return view('welcome', compact( 'totalSales', 'totalCustomers', 'totalProducts'));
    }
}
