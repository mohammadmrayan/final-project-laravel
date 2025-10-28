<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function create(){
        $restaurants = Restaurant::all();
        return view('admin.meals.create', compact('restaurants'));
    }

    public function store(Request $r){
        $data = $r->validate([
            'restaurant_id'=>'required|exists:restaurants,id',
            'name'=>'required',
            'description'=>'nullable',
            'price'=>'required|numeric',
            'image_url'=>'nullable|url'
        ]);
        Meal::create($data);
        return redirect()->route('admin.restaurants.index')->with('success','Meal created.');
    }

    public function edit(Meal $meal){
        $restaurants = Restaurant::all();
        return view('admin.meals.edit', compact('meal','restaurants'));
    }

    public function update(Request $r, Meal $meal){
        $data = $r->validate([
            'restaurant_id'=>'required|exists:restaurants,id',
            'name'=>'required',
            'description'=>'nullable',
            'price'=>'required|numeric',
            'image_url'=>'nullable|url'
        ]);
        $meal->update($data);
        return back()->with('success','Meal updated.');
    }

    public function destroy(Meal $meal){
        $meal->delete();
        return back()->with('success','Meal deleted.');
    }
}
