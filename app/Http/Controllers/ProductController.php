<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCreate;
use App\Http\Resources\ProductResource;
use App\Services\ProductServices;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productServices;
    public function __construct(ProductServices $service)
    {
        $this->productServices = $service;
    }

    public function createProduct(ProductCreate $request)
    {
        $response = $this->productServices->createProduct($request->validated());

        return new ProductResource($response);
    }


    public function getProducts(){
        $record =  $this->productServices->getProduct();
        return ProductResource::collection($record);

    }


    public function deleteProduct($id){
        $response = $this->productServices->delete($id);
        return response()->json(['message' => 'Product deleted successfully']);
    }

    public function task2(Request $request){
        $response = $this->productServices->process($request);
        return response()->json($response);
    }


}
