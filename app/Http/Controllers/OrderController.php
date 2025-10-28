<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(){
        $orders = auth()->user()->orders()->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order){
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items.meal');
        return view('orders.show', compact('order'));
    }

    public function checkout(){
        $cart = session('cart', []);
        if(empty($cart)) return back()->with('success','Cart is empty.');

        DB::transaction(function() use ($cart){
            $total = collect($cart)->sum(fn($i)=>$i['price']*$i['qty']);
            $order = Order::create([
                'user_id'=>auth()->id(),
                'total'=>$total,
                'status'=>'placed'
            ]);
            foreach($cart as $line){
                OrderItem::create([
                    'order_id'=>$order->id,
                    'meal_id'=>$line['meal_id'],
                    'quantity'=>$line['qty'],
                    'price'=>$line['price']
                ]);
            }
        });

        session()->forget('cart');
        return redirect()->route('orders.index')->with('success','Order placed successfully.');
    }
}
