<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtener estadísticas usando el stored procedure
        $stats = DB::select('CALL sp_dashboard_stats()')[0];
        
        // Obtener productos más vendidos
        $topProducts = DB::select('CALL sp_top_selling_products(5)');
        
        // Obtener pedidos recientes
        $recentOrders = DB::select('CALL sp_recent_orders(10)');
        
        // Obtener productos por categoría
        $categoryStats = DB::select('CALL sp_category_product_count()');
        
        // Convertir a colecciones para facilitar el uso en la vista
        $topProducts = collect($topProducts)->map(function ($product) {
            // Cargar la relación de producto para obtener la imagen
            $productModel = Product::find($product->id);
            $product->image = $productModel ? $productModel->image : null;
            return $product;
        });
        
        $recentOrders = collect($recentOrders)->map(function ($order) {
            // Agregar relación de usuario
            $orderModel = Order::with('user')->find($order->id);
            $order->user = $orderModel ? $orderModel->user : null;
            $order->created_at = $orderModel ? $orderModel->created_at : now();
            return $order;
        });
        
        return view('admin.dashboard', compact(
            'stats',
            'topProducts',
            'recentOrders',
            'categoryStats'
        ));
    }
}
