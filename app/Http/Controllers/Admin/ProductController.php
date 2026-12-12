<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a grid listing of the resource.
     */
    public function grid()
    {
        return view('admin.ecommerce.products.grid');
    }

    /**
     * Display a grid with a sidebar listing of the resource.
     */
    public function grid_sidebar()
    {
        return view('admin.ecommerce.products.grid_sidebar');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.ecommerce.products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ecommerce.products.create');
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
    public function show()
    {
        return view('admin.ecommerce.products.show');
    }

    /**
     * Display the specified resource.
     */
    public function show_v2()
    {
        return view('admin.ecommerce.products.show_v2');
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

    /**
     * Display shopping cart.
     */
    public function cart()
    {
        return view('admin.ecommerce.products.cart');
    }

    /**
     * Display checkout.
     */
    public function checkout()
    {
        return view('admin.ecommerce.products.checkout');
    }
}
