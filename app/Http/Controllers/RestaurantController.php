<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::select('id','name','description','image_url')->get();
        return view('restaurants.index', compact('restaurants'));
    }

    public function show(Restaurant $restaurant)
    {
        $meals = $restaurant->meals()->select('id','name','description','price','image_url','restaurant_id')->get();
        return view('restaurants.show', compact('restaurant','meals'));
    }
}
