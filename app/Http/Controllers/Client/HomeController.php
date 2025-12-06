<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Obtener todas las categorías para mostrar en el home
        $categories = Category::all();
        
        // Productos destacados (los más recientes o más vendidos)
        $featuredProducts = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();
        
        return view('client.home', compact('categories', 'featuredProducts'));
    }
}
