<?php

namespace Database\Seeders;

use App\Models\SchoolLevel;
use App\Models\Service;
use App\Models\Slot;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Individual Tutoring',
                'description' => 'One-to-one tutoring session with a dedicated tutor.',
                'duration_minutes' => 60,
                'price' => 25.00,
            ],
            [
                'name' => 'Homework Support',
                'description' => 'Focused support with homework and study planning.',
                'duration_minutes' => 60,
                'price' => 20.00,
            ],
            [
                'name' => 'Exam Preparation',
                'description' => 'Focused preparation for upcoming exams.',
                'duration_minutes' => 90,
                'price' => 35.00,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        foreach (['Primary', 'Secondary'] as $level) {
            SchoolLevel::create(['name' => $level]);
        }

        foreach ([
            'Mathematics',
            'English',
            'Science',
            'Dutch',
        ] as $subject) {
            Subject::create(['name' => $subject]);
        }

        $startDate = Carbon::today()->addDay();

        for ($day = 0; $day < 14; $day++) {
            $date = $startDate->copy()->addDays($day);

            foreach ([
                ['16:00', '17:00'],
                ['17:00', '18:00'],
                ['18:00', '19:00'],
            ] as [$start, $end]) {
                Slot::create([
                    'date' => $date->toDateString(),
                    'start_time' => $start,
                    'end_time' => $end,
                    'capacity' => 1,
                ]);
            }
        }
    }
}