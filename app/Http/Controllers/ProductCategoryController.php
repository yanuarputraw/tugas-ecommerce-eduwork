<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ProductCategory::withCount('products')
        -> paginate(10);
         
        return view('dashboard.product_category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.product_category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $namecheck = ProductCategory::where('name', $validated['name'])->exists();

        if ($namecheck) {
            return back()
            ->withInput()
            ->withErrors(['name' => 'Category name already exists.']);
        }else {
            $category = new ProductCategory;
            $category->name = $validated['name'];
            $category->save();
            return redirect()
                ->route('product-category.index')
                ->with('success', 'Product Category created successfully.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductCategory $product_categories)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    
    public function edit(string $id)
    {
        $category = ProductCategory::findOrFail($id);
        return view('dashboard.product_category.edit', compact('category'));
    }
    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category_name_check = ProductCategory::where('name', $request->name)
                                ->exists();
        if ($category_name_check) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'Category name already exists.']);
        }

        else {
            $category = ProductCategory::findOrFail($id);
            $category->name = $request->name;
            $category->save();

            return redirect()
                ->route('product-category.index')
                ->with('success', 'Product Category updated successfully.');
        }  
    }
    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy(string $id)
    {
        $category = ProductCategory::findOrFail($id);
        $category->delete();

        return redirect()
            ->route('product-category.index')
            ->with('success', 'Product Category deleted successfully.');
    }
}