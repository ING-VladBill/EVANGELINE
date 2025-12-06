<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with('items.product')
            ->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        return view('client.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string',
            'shipping_address' => 'required|array',
            'shipping_address.street' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.state' => 'required|string',
            'shipping_address.zip' => 'required|string',
            'shipping_address.country' => 'required|string',
        ]);

        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        try {
            // Usar el stored procedure para crear el pedido
            $result = DB::select('CALL sp_create_order(?, ?, ?, ?)', [
                auth()->id(),
                $cart->id,
                $validated['payment_method'],
                json_encode($validated['shipping_address'])
            ]);

            $orderId = $result[0]->order_id;

            return redirect()->route('client.orders.detail', $orderId)
                ->with('success', '¡Pedido realizado exitosamente!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al procesar el pedido: ' . $e->getMessage());
        }
    }

    public function orders()
    {
        // Obtener pedidos del usuario usando stored procedure
        $orders = DB::select('CALL sp_orders_by_user(?)', [auth()->id()]);
        
        return view('client.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with(['items.product', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        
        return view('client.order-detail', compact('order'));
    }
}
