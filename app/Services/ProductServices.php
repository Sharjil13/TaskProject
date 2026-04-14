<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;

class ProductServices extends BaseService
{
    public function __construct(Product $product)
    {
        parent::__construct($product);
    }
    public function createProduct(array $data)
    {
        return $this->create($data);
    }

    public function getProduct(){
        return $this->query()->paginate(10);
    }
    public function deleteProduct($id){
        return $this->query()->find($id)->delete(true);
    }



    public function process($request)
    {
        $records = Http::get("https://jsonplaceholder.typicode.com/posts?_limit=10");

        if ($records->failed()) {
            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
        $posts = $records->json();

        // Search Query
        if ($request->has('search')) {
            $search = strtolower($request->search);

            $posts = array_filter($posts, function ($post) use ($search) {
                return str_contains(strtolower($post['title']), $search);
            });
        }

        $formatted = array_map(function ($post) {
            return [
                'id'=> $post['id'],
                'title' => $post['title'],
                'body' => $post['body']
            ];
        }, $posts);

        return $formatted;
    }
}
