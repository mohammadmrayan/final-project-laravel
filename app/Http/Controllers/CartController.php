<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) { $total += $item['price'] * $item['qty']; }
        return view('cart.index', compact('cart','total'));
    }

    public function add(Request $request)
    {
        $request->validate(['meal_id'=>'required|integer']);
        $meal = Meal::findOrFail($request->meal_id);

        $cart = session('cart', []);
        if (isset($cart[$meal->id])) {
            $cart[$meal->id]['qty'] += 1;
        } else {
            $cart[$meal->id] = [
                'id' => $meal->id,
                'name' => $meal->name,
                'price' => (float) $meal->price,
                'image_url' => $meal->image_url,
                'qty' => 1,
            ];
        }
        session(['cart' => $cart]);
        return back()->with('success', 'Added to cart');
    }

    public function remove(Request $request)
    {
        $request->validate(['meal_id'=>'required|integer']);
        $cart = session('cart', []);
        unset($cart[$request->meal_id]);
        session(['cart' => $cart]);
        return back();
    }

    public function clear()
    {
        session()->forget('cart');
        return back();
    }
}
