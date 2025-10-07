<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 1, 1000),
            'barcode' => $this->faker->ean13(),
            // ASIGNA category_id de forma aleatoria. 
            // NOTA: Al correr seeders debes crear categories primero.
            'category_id' => Category::inRandomOrder()->first()->id,
        ];
    }
}

