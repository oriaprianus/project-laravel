<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(mt_rand(2, 8)),
            'slug' => $this->faker->slug(),
            'excerpt' => $this->faker->paragraph(),
            // 'body' => '<p>' . implode('</p><p>', $this->faker->paragraphs(mt_rand(4, 8))) . '<p>',
            // 'body' => collect($this->faker->paragraphs(mt_rand(4, 8)))
            //     ->map(function ($P) {
            //         return "<p>$P<P>";
            //     }),
            // dibawah adl sintaks php yg baru
            'body' => collect($this->faker->paragraphs(mt_rand(4, 8)))
                ->map(fn ($P) => "<p>$P<P>")
                ->implode(''),
            'user_id' => mt_rand(1, 3),
            'category_id' => mt_rand(1, 2)
        ];
    }
}
