<?php

namespace Database\Factories;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ApiKey>
 */
class ApiKeyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => 'key-'.Str::uuid(),
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'key' => hash('sha256', 'kool_'.Str::random(40)),
        ];
    }

    /**
     * Create an API key with a known plaintext secret.
     */
    public function withPlainKey(string $plainKey): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => hash('sha256', $plainKey),
        ]);
    }
}
