<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $courses = Course::factory()
            ->count(6)
            ->create();

        Student::factory()
            ->count(25)
            ->recycle($courses)
            ->create();
    }
}
