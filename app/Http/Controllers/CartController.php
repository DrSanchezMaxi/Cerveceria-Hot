<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;      // <-- IMPORTANTE
use App\Models\OrderItem;  // <-- IMPORTANTE

class CartController extends Controller
{
    private function getCart()   { return session()->get('cart', []); }
    private function saveCart($c){ session(['cart' => $c]); }

    public function add(Product $product, Request $request)
    {
        $qty = max(1, (int)$request->input('qty', 1));
        if ($product->stock < $qty) return back()->with('error','Stock insuficiente');

        $cart = $this->getCart();
        if (!isset($cart[$product->id])) {
            $cart[$product->id] = [
                'name'    => $product->name,
                'price'   => (float)$product->price,
                'size_ml' => $product->size_ml,
                'qty'     => 0,
            ];
        }
        $cart[$product->id]['qty'] += $qty;
        $this->saveCart($cart);
        return back()->with('ok','Agregado al carrito');
    }

    public function show()
    {
        $cart = $this->getCart();
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        return view('cart.show', compact('cart','total'));
    }

    public function update(Product $product, Request $request)
    {
        $qty = max(0, (int)$request->input('qty', 0));
        $cart = $this->getCart();

        if (isset($cart[$product->id])) {
            if ($qty === 0) {
                unset($cart[$product->id]);
            } else {
                if ($product->stock < $qty) return back()->with('error','Stock insuficiente');
                $cart[$product->id]['qty'] = $qty;
            }
            $this->saveCart($cart);
        }
        return back()->with('ok','Carrito actualizado');
    }

    public function remove(Product $product)
    {
        $cart = $this->getCart();
        unset($cart[$product->id]);
        $this->saveCart($cart);
        return back()->with('ok','Producto eliminado');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('ok','Carrito vaciado');
    }

    // =======================
    //      CHECKOUT
    // =======================
    public function checkout(Request $request)
    {
        $cart = $this->getCart();
        if (empty($cart)) return back()->with('error','El carrito está vacío');

        $data = $request->validate([
            'customer_name'   => 'required|string|min:2',
            'phone'           => 'required|string|min:6',
            'delivery_method' => 'required|in:pickup,delivery',
            'address'         => 'nullable|string',
        ]);

        // Revalidar stock
        foreach ($cart as $pid => $item) {
            $p = Product::findOrFail($pid);
            if ($p->stock < $item['qty']) {
                return back()->with('error', "Sin stock suficiente de {$p->name}");
            }
        }

        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

        // ✅ Retornamos el Order desde la transacción
        $order = DB::transaction(function () use ($data, $cart, $total) {
            // Crear orden
            $order = Order::create($data + ['total' => $total]);

            // Crear ítems + descontar stock
            foreach ($cart as $pid => $item) {
                $order->items()->create([
                    'product_id' => (int) $pid,
                    'qty'        => (int) $item['qty'],
                    'unit_price' => (float) $item['price'],
                    'subtotal'   => (float) $item['price'] * (int) $item['qty'],
                ]);

                Product::where('id', (int) $pid)->decrement('stock', (int) $item['qty']);
            }

            return $order; // 👈 clave
        });

        // Vaciar carrito y redirigir
        session()->forget('cart');

        // Podés pasar el modelo o el id; te dejo ambas válidas:
        // return redirect()->route('order.thanks', $order);
        return redirect()->route('order.thanks', ['order' => $order->id]);
    }

    public function thanks(Order $order)
        {
            $order->load('items.product');
            return view('order.thanks', compact('order'));
        }
}
