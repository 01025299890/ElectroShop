<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\DailyVisits;
use Illuminate\Support\Facades\Redis;
use Carbon\Carbon; 

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todayCount = Redis::scard('visits:' . Carbon::today()->format('Y-m-d')) ?? 0;
        $history=DailyVisits::latest()->take(7)->get();
        if($history->isNotEmpty()){
            $history=$history->sum('visit_count');
        }else{
            $history=$todayCount;
        }
        $query = Product::query();

        if (request()->has('type')) {
            $query->where('type', request('type'));
        }

        $products = $query->paginate(9);

        return view('products.index', compact('products', 'todayCount', 'history'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $product = $request->validated();

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('products', $imageName, 'public');
            $product['image'] = $imagePath;
        }

        Product::create($product);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
    {
        // 1️⃣ جلب المنتج من قاعدة البيانات (Model)
        $product = Product::findOrFail($id);

        // 2️⃣ جلب البيانات المصرح بها من الـ request
        $data = $request->validated();

        // 3️⃣ رفع الصورة وحذف القديمة لو موجودة
        if ($request->hasFile('image')) {
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }

            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('products', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        // 4️⃣ تحديث المنتج
        $product->update($data);

        // 5️⃣ رسالة نجاح
        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
