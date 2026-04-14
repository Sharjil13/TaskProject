<?php

namespace App\Http\Controllers;

use App\Services\Task3Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Task3Controller extends Controller
{
    private $task3Service;
    public function __construct(Task3Service $task3)
    {
        $this->task3Service = $task3;
    }

    public function index(Request $request)
    {
        $record = $this->task3Service->scrapPage($request);
        return response()->json($record);
    }


    public function fetchApi()
    {
        $response = Http::withHeaders([
            'User-Agent' => 'MyCustomAgent/1.0',
            'Accept' => 'application/json',
        ])->retry(3, 1000)->get('https://jsonplaceholder.typicode.com/posts');

        return response()->json([
            'status' => $response->status(),
            'data' => $response->json()
        ]);
    }
}
