<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    protected $faker;

    public function index()
    {
        $this->faker = \Faker\Factory::create();

        $products = [];

        for ($i = 1; $i <= 100; $i++) {
            $products[] = (object)[
                'id' => $i,
                'name' => $this->faker->word(),
                'price' => $this->faker->numberBetween(10000, 500000),
                'stock' => $this->faker->numberBetween(1, 100),
                'created_at' => $this->faker->dateTimeBetween('2020-01-01', 'now')->format('Y-m-d'),
            ];
        }

        return view('product.index', compact('products'));
    }
}
