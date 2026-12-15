<?php

namespace Database\Factories;

use App\Core\Enums\UserRole;
use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('628##########'),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Coordinator,
            'is_active' => true,
            'avatar' => null,
            'last_login_at' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function superAdmin(): static
    {
        return $this->state(['role' => UserRole::SuperAdmin]);
    }

    public function admin(): static
    {
        return $this->state(['role' => UserRole::Admin]);
    }

    public function pic(): static
    {
        return $this->state(['role' => UserRole::Pic]);
    }

    public function coordinator(): static
    {
        return $this->state(['role' => UserRole::Coordinator]);
    }

    public function finance(): static
    {
        return $this->state(['role' => UserRole::Finance]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
