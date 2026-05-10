<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        return [
            'title' => "task{$taskNumber}",
            'description' => "this is task{$taskNumber} description",
            'due_date' => fake()->dateTimeBetween('+1 days', '+90 days'),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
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
