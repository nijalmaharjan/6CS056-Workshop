<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Add sample students so the pagination has several pages to show.
     */
    public function run(): void
    {
        $missing = 22 - Student::count();

        if ($missing > 0) {
            Student::factory()->count($missing)->create();
        }
    }
}
