<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product');
        
        return view('client.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Verificar stock
        if (!$product->hasStock($validated['quantity'])) {
            return back()->with('error', 'Stock insuficiente para este producto.');
        }

        $cart = $this->getOrCreateCart();

        // Verificar si el producto ya está en el carrito
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            // Actualizar cantidad
            $newQuantity = $cartItem->quantity + $validated['quantity'];
            
            if (!$product->hasStock($newQuantity)) {
                return back()->with('error', 'Stock insuficiente para agregar más unidades.');
            }
            
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Crear nuevo item
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $product->price,
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::findOrFail($id);

        // Verificar stock
        if (!$cartItem->product->hasStock($validated['quantity'])) {
            return back()->with('error', 'Stock insuficiente.');
        }

        $cartItem->update($validated);

        return back()->with('success', 'Carrito actualizado.');
    }

    public function remove($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Obtener o crear carrito para el usuario actual o sesión
     */
    private function getOrCreateCart()
    {
        if (auth()->check()) {
            // Usuario autenticado
            $cart = Cart::firstOrCreate([
                'user_id' => auth()->id(),
            ]);
        } else {
            // Usuario invitado (por sesión)
            $sessionId = session()->getId();
            $cart = Cart::firstOrCreate([
                'session_id' => $sessionId,
            ]);
        }

        return $cart;
    }
}
