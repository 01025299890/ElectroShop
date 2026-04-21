<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CustomerProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $products = Product::all();
        $mixers = Product::where('type', 'mixer')->get()->take(3);
        $hand_blenders = Product::where('type', 'hand_blender')->get()->take(3);
        $food_processors = Product::where('type', 'food_processor')->get()->take(3);
        return view('customer.index', compact('mixers', 'hand_blenders', 'food_processors'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('customer.show', compact('product'));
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
        //
    }
    public function productsByType($type, Request $request)
    {
        if($type == 'all'){
            $products = Product::where('type', 'mixer')->orWhere('type', 'hand_blender')->orWhere('type', 'food_processor')->get();
            return view('customer.allProductsByType', compact('products'));
        }
        
        $filterType = $request->input('type', $type);
        // لو فيه فلترة على النوع في request، استخدمها، وإلا استخدم $type من الرابط
        if($filterType){

            $products = Product::where('type', $filterType)->get();
        }
        else{
            $products = Product::all();
        }
        
        return view('customer.allProductsByType', compact('products'));
    }

}
