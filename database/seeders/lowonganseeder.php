<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class lowonganseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            \DB::table('lowongan')->insert([
                'title' => fake()->jobTitle(),
                'company' => fake()->company(),
                'location' => fake()->city(),
                'salary' => 'Rp ' . fake()->numberBetween(3000000, 15000000),
                'job_type' => fake()->randomElement(['Full-time', 'Part-time', 'Contract', 'Internship']),
                'description' => fake()->paragraph(3),
                'requirements' => fake()->paragraph(2),
                'contact_email' => fake()->companyEmail(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
