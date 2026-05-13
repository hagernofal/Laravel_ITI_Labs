<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected static int $taskCounter = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    $taskNumber = self::$taskCounter++;

    $randomUser = User::inRandomOrder()->first() ?? User::factory();

    return [
        'title' => "task{$taskNumber}",
        'slug' => Str::slug("task{$taskNumber}"),
        'description' => "this is task{$taskNumber} description",
        'due_date' => fake()->dateTimeBetween('+1 days', '+90 days'),
        'user_id' => $randomUser->id ?? $randomUser,
        'assignee_id' => User::inRandomOrder()->first()->id ?? User::factory(),
        'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']), // ضيف دول بالمرة عشان الـ Factory يملأهم
        'status' => fake()->randomElement(['to-do', 'in_progress', 'done']),
    ];
}

    /**
     * Reset the task counter for multiple seeding runs.
     */
    public static function resetTaskCounter(): void
    {
        self::$taskCounter = 1;
    }
}
