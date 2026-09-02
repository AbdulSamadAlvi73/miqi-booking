<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SlotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '17:00:00',
            'end_time' => '18:00:00',
            'capacity' => 1,
        ];
    }
}