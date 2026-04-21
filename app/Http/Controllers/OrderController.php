<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use Illuminate\Http\Request;
use App\Models\Order;
class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Order $order)
    {

        return view('customer.order_success', compact('order'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        $orderData = $request->validated();
        
       $order = Order::create($orderData);

        return redirect()->route('customer-order.success', ['order' => $order->id]);
        
    }

    public function showOrderForAdmin(Request $request)
    {
        $query = Order::query();

        // بحث
        if ($request->has('search') && $request->search != '' ) {
            $search = $request->search;
            $query->withTrashed()-> where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('address', 'like', "%$search%")
                    ->orWhere('notes', 'like', "%$search%")
                    ->orWhere('backup_phone', 'like', "%$search%");
            });
        }

        // إظهار المحذوفين فقط لو موجودة الفلتر
        if ($request->has('trashed')) {
            $query->onlyTrashed();
            
            if(request()->has('DeleteAllTrashed')){
                $trashedOrders = Order::onlyTrashed()->get();
                foreach($trashedOrders as $trashedOrder){
                    $trashedOrder->forceDelete();
                }
                return redirect()->route('dashboard')->with('danger', 'تم حذف جميع الأوردرات المحذوفة نهائيًا!');
    
            } 
        }

        $orders = $query->orderByDesc('id')->get();

        return view('orders', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::withTrashed()->findOrFail($id);
        if($order->trashed()){
            $order->forceDelete();
            return redirect()->route('dashboard')->with('danger', 'الأوردر اتمسح بشكل نهائي!');
        }
        else{
            $order->delete();
            return redirect()->route('dashboard')->with('success', 'تم التسليم بنجاح!');
        }
    }
}
