<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('home', compact('products'));
    }

    public function addToCart(Request $request)
    {

        $product = Product::find($request->id);
        $customerId = Auth::id();

        if (!$customerId) {
            return redirect()->route('login')->with('error', 'You must be logged in to add items to your cart.');
        }

        // dd($customerId);

        $cartItem = Cart::where('prod_id', $product->prod_id)->where('cust_id', $customerId)->first();
        //  dd($customerId->cust_id);




        if ($cartItem) {
            $cartItem->quantity += max(1, $request->quantity);
            $cartItem->save();
        } else {
            Cart::create([
                'prod_id' => $product->prod_id,
                'cust_id' => $customerId,
                'quantity' => max(1, $request->quantity),
            ]);
        }
        $cartCount = Cart::where('cust_id', $customerId)->sum('quantity');
        $this->updateCartCountInSession();

        return redirect()->route('cart.view')->with('success', 'Product added to cart successfully!');
    }
    public function viewCart()
    {
        $customerId = Auth::id();
        $cart = Cart::with('product')->where('cust_id', $customerId)->get();
        return view('addtocart', compact('cart'));
    }
    public function update(Request $request)
    {
        $customerId = Auth::id();
        $cartItem = Cart::where('prod_id', $request->id)->where('cust_id', $customerId)->first();

        if ($cartItem) {
            $cartItem->quantity = max(1, $request->quantity);
            $cartItem->save();
        }

        return redirect()->route('cart.view')->with('success', 'Cart updated successfully!');
    }

    public function removeFromCart(Request $request)
    {
        $customerId = Auth::id();
        $cartItem = Cart::where('prod_id', $request->id)->where('cust_id', $customerId)->first();
    
        if ($cartItem) {
            $cartItem->delete();
        }
    
        // Update the cart count in the session
        $this->updateCartCountInSession();
    
        return redirect()->route('cart.view')->with('success', 'Item removed from cart successfully!');
    }
    
    public function updateCartCountInSession()
    {
        $customerId = Auth::id();

        // Count distinct cart items for the user
        $cartCount = Cart::where('cust_id', $customerId)->count();

        // Update the session with the distinct cart item count
        session(['cartCount' => $cartCount]);
    }



     public function getCartCount()
    {
        $cartCount = session('cartCount', 0);
        return response()->json(['cartCount' => $cartCount]);
    }
}
