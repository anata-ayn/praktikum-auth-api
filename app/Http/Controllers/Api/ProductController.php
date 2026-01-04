<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'success' => true,
            'message' => 'List Data Product',
            'data'    => $products
        ], 200);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product Not Found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Product',
            'data'    => $product
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'   => 'required',
            'price'  => 'required|numeric',
            'stock'  => 'required|integer',
            'sku'    => 'required|unique:products',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $product = Product::create([
            'name'   => $request->name,
            'price'  => $request->price,
            'stock'  => $request->stock,
            'sku'    => $request->sku,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product Created Successfully',
            'data'    => $product
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product Not Found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'   => 'required',
            'price'  => 'required|numeric',
            'stock'  => 'required|integer',
            'sku'    => 'required|unique:products,sku,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $product->update([
            'name'   => $request->name,
            'price'  => $request->price,
            'stock'  => $request->stock,
            'sku'    => $request->sku,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product Updated Successfully',
            'data'    => $product
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product Not Found',
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product Deleted Successfully',
        ], 200);
    }
}