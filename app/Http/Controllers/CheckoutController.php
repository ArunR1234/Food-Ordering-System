<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{

    public function checkout()
    {
        $userId = Session::get('user_id');
        $cartItems = Cart::with('menu')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn($item) => $item->menu !== null)
            ->values();
        $total = $cartItems->sum(fn($item) => $item->menu->price * $item->quantity);
        if ($cartItems->isEmpty()) {
             return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }
        return view('checkout', compact('cartItems', 'total'));
    }



    public function complete(Request $request)
    {
        $userId = Session::get('user_id');
        $cartItems = Cart::with('menu')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn($item) => $item->menu !== null)
            ->values();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($userId, $cartItems) {
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item->menu_id,
                    'quantity' => $item->quantity,
                ]);
            }

            Cart::where('user_id', $userId)->delete();
        });

        return redirect()->route('menu')->with('success', 'Order placed successfully!');
    }
}


