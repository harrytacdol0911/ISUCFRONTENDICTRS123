<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductApiService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.api_base_url', 'https://kwikweb.live/api');
    }

    public function getProducts(array $params = [])
{
    try {
        $response = Http::timeout(30)->get($this->baseUrl . '/products/display', $params);
        
        if ($response->successful()) {
            return $response->json();
        }
        
        Log::error('API Error: ' . $response->status() . ' - ' . $response->body());
        return [
            'error' => 'API returned status ' . $response->status() . ': ' . $response->body()
        ];
    } catch (\Exception $e) {
        Log::error('API Exception: ' . $e->getMessage());
        return [
            'error' => 'Could not connect to the API. ' . $e->getMessage()
        ];
    }
}

    public function getAllProducts()
    {
        $response = Http::timeout(30)->get($this->baseUrl . '/products');
        
        if ($response->successful()) {
            return $response->json();
        }
        
        return null;
    }

    public function getProduct($id)
    {
        $response = Http::timeout(30)->get($this->baseUrl . '/products/' . $id);
        
        if ($response->successful()) {
            return $response->json();
        }
        
        return null;
    }


    public function createProduct(array $data)
    {
        $response = Http::timeout(30)->attach(
            'image', file_get_contents($data['image']->getRealPath()), $data['image']->getClientOriginalName()
        )->post($this->baseUrl . '/products', [
            'product_name' => $data['product_name'],
            'quantity' => $data['quantity'],
            'price' => $data['price'],
        ]);

        if ($response->successful()) {
            return $response->json();
        }
        
        return ['error' => $response->body()];
    }


    public function updateProduct($id, array $data)
    {
        $request = Http::timeout(30);
        
        if (isset($data['image']) && $data['image']) {
            $request = $request->attach(
                'image', file_get_contents($data['image']->getRealPath()), $data['image']->getClientOriginalName()
            );
        }
        
        $response = $request->post($this->baseUrl . '/products/' . $id . '?_method=PUT', [
            'product_name' => $data['product_name'],
            'quantity' => $data['quantity'],
            'price' => $data['price'],
        ]);

        if ($response->successful()) {
            return $response->json();
        }
        
        return ['error' => $response->body()];
    }

    public function deleteProduct($id)
    {
        $response = Http::timeout(30)->delete($this->baseUrl . '/products/' . $id);
        
        return $response->successful();
    }
}