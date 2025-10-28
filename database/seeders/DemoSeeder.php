<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\Meal;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
       $restaurants = [
  ['name'=>'Pizza Palace', 'description'=>'Best Italian pizzas...', 'image_url'=>'/images/pizza.jpg'],
  ['name'=>'Burger Hub',  'description'=>'Juicy burgers...',        'image_url'=>'/images/burger.jpg'],
  ['name'=>'Sushi Master','description'=>'Authentic sushi...',      'image_url'=>'/images/sushi.jpg'],
  ['name'=>'Taco Town',   'description'=>'Mexican tacos...',        'image_url'=>'/images/taco.jpg'],
  ['name'=>'Steak House', 'description'=>'Grilled steaks...',       'image_url'=>'/images/steak.jpg'],
  ['name'=>'Vegan Vibes', 'description'=>'Healthy vegan meals.',    'image_url'=>'/images/vegan.jpg'],
];

        foreach ($restaurants as $r) {
            $res = Restaurant::updateOrCreate(['name'=>$r['name']], $r);

            $meals = [
                ['name'=>'Chef Special','description'=>'Best seller','price'=>9.99,'image_url'=>null],
                ['name'=>'Combo Meal','description'=>'Great value combo','price'=>12.50,'image_url'=>null],
                ['name'=>'Family Box','description'=>'Serves 3-4','price'=>19.00,'image_url'=>null],
            ];
            foreach ($meals as $m) {
                Meal::updateOrCreate(
                    ['restaurant_id'=>$res->id,'name'=>$m['name']],
                    $m + ['restaurant_id'=>$res->id]
                );
            }
        }
    }
}
