<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{

    public function cart()
    {
        $userId = Session::get('user_id');

        $cartItems = Cart::with('menu')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn($item) => $item->menu !== null)
            ->values();

        $total = $cartItems->sum(fn($item) => $item->menu->price * $item->quantity);

        return view('cart', compact('cartItems', 'total'));
    }


    public function cartadd(Request $request, $id)
    {
        $userId = session()->get('user_id');
        $menu   = Menu::find($id);

        if (!$menu) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Item not found.'], 404);
            }
            return back()->with('error', 'Item not found.');
        }

        $cart = Cart::where('menu_id', $id)->where('user_id', $userId)->first();

        if ($cart) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Item already added to cart!']);
            }
            return redirect()->back()->with('error', 'Item already added to cart!');
        }

        Cart::create([
            'menu_id' => $id,
            'quantity' => 1,
            'user_id' => $userId,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Item added to cart!']);
        }

        return back()->with('success', 'Item added to cart!');
    }


    public function cartupdate(Request $request)
    {
        $userId = Session::get('user_id');
        $quantities = $request->input('quantities', []);

        if (is_array($quantities)) {
            foreach ($quantities as $cartId => $quantity) {
                Cart::where('id', (int) $cartId)
                    ->where('user_id', $userId)
                    ->update(['quantity' => max(1, (int) $quantity)]);
            }
        }

        return redirect()->route('cart')->with('success', 'Cart updated');
    }

    public function cartremove($id)
    {
        $userId = session()->get('user_id');
        Cart::where('id', $id)->where('user_id', $userId)->delete();

        return redirect()->route('cart')->with('success', 'Item removed successfully!');
    }

    public function liveUpdate(Request $request)
    {
        $userId = Session::get('user_id');
        $request->validate([
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = max(1, (int) $request->quantity);
        $cartItem = Cart::where('id', $request->id)->where('user_id', $userId)->first();

        if ($cartItem) {
            $cartItem->update(['quantity' => $quantity]);

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => 'Cart updated',
                    'quantity' => $quantity,
                ]);
            }

            return redirect()->back()->with('success', 'Cart updated');
        }

        return response()->json(['error' => 'Item not found'], 404);
    }

    public function menuUpdate(Request $request)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return response()->json(['error' => 'Please login to add items to cart.'], 401);
        }

        $menuId = $request->input('menu_id');
        $quantity = (int) $request->input('quantity');

        $menu = Menu::find($menuId);
        if (!$menu) {
            return response()->json(['error' => 'Item not found.'], 404);
        }

        if ($quantity <= 0) {
            Cart::where('menu_id', $menuId)->where('user_id', $userId)->delete();
            $cartCount = Cart::where('user_id', $userId)->count();

            return response()->json([
                'success' => 'Item removed from cart!',
                'quantity' => 0,
                'cart_count' => $cartCount
            ]);
        }

        $cart = Cart::where('menu_id', $menuId)->where('user_id', $userId)->first();

        if ($cart) {
            $cart->update(['quantity' => $quantity]);
            $cartCount = Cart::where('user_id', $userId)->count();
            return response()->json([
                'success' => 'Cart updated!',
                'quantity' => $quantity,
                'cart_count' => $cartCount
            ]);
        } else {
            Cart::create([
                'menu_id' => $menuId,
                'quantity' => $quantity,
                'user_id' => $userId,
            ]);
            $cartCount = Cart::where('user_id', $userId)->count();
            return response()->json([
                'success' => 'Item added to cart!',
                'quantity' => $quantity,
                'cart_count' => $cartCount
            ]);
        }
    }
}
