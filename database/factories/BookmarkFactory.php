<?php

namespace Database\Factories;

use App\Models\Bookmark;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bookmark>
 */
class BookmarkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory();

        return [
            'title' => fake()->sentence(4),
            'url' => fake()->url(),
            'description' => fake()->optional()->paragraph(),
            'user_id' => $user,
            'folder_id' => Folder::factory()->for($user, 'user'),
        ];
    }

    public function withoutFolder(): static
    {
        return $this->state(fn (array $attributes) => [
            'folder_id' => null,
        ]);
    }
}
