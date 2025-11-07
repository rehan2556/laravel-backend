<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{

    public function index(Request $request, $type = null)
    {
        $perPage = $request->input('per_page', 12);
        $categoryIds = $request->input('category_id'); // can be single or array
        $query = Product::with('category');

        // ✅ If one or multiple category IDs exist
        if ($categoryIds) {
            $query->whereIn('category_id', (array) $categoryIds);
        }

        if ($type === 'is_home') {
            $products = $query->available()->latest()->take(3)->get();
        } elseif ($type === 'admin_product') {
            $products = $query->paginate(10);
        } else {
            $products = $query->available()->paginate($perPage);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product list fetched successfully',
            'data' => $products
        ], 200);
    }






    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
            'is_available' => 'boolean'
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = Storage::url($path);
        }

        $product = Product::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 200);
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product fetched successfully',
            'data' => $product
        ], 200);
    }
    public function update(Request $request, $id)
    {
    
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
            ], 404);
        }
        $request->validate([
            'product_name' => 'sometimes|string|max:255',
            'price'        => 'sometimes|numeric',
            'quantity'     => 'sometimes|integer',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id'  => 'sometimes|exists:categories,id',
            'is_available' => 'boolean'
        ]);
        $data = $request->all();
        // Image upload
        if ($request->hasFile('image')) {
            // delete old image
            if ($product->image) {
                $oldPath = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }
            // upload new image
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = Storage::url($path);
        } 
        else 
        {
            Log::warning("No image uploaded in request");
        }
        $product->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ], 200);
    }


    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
            ], 404);
        }

        if ($product->image) {
            $oldPath = str_replace('/storage/', '', $product->image);
            Storage::disk('public')->delete($oldPath);
        }

        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully'
        ], 200);
    }
}
