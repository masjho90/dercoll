<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=> fake()->sentence(mt_rand(2,8)),
            // untuk sentence berfungsi sebagai memberi kata kata dan mt_rand itu untuk random, dan parameter 2,8, 2 minimal dan 8 maximal kata
            'slug'=> fake()->slug(),
            'excerpt'=> fake()->paragraph(),
            // 'body'=> fake()->paragraphs(mt_rand(5,10)),
            'body'=> collect(fake()->paragraphs(mt_rand(5,10)))
                ->map(function($p){
                    return "<p>$p</p>";
                })
                ->implode(''),
            'user_id'=> mt_rand(1,2),
            'category_id'=> mt_rand(1,3)
        ];
    }
}
