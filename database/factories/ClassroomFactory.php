<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classroom>
 */
class ClassroomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    
public function definition(): array
{
    $classrooms = [
        '11 PPLG 1' => 'PPLG',
        '11 PPLG 3' => 'PPLG',
        '11 PPLG 6' => 'PPLG',
        '11 ANIMASI 1' => 'ANIMASI',
        '11 ANIMASI 2' => 'ANIMASI',
        '11 DKV 1' => 'DKV',
        '11 DKV 5' => 'DKV',
        '12 PPLG 3' => 'PPLG',
        '11 ANIMASI 3' => 'ANIMASI',
        '11 ANIMASI 5' => 'ANIMASI',
    ];

    $name = fake()->unique()->randomElement(array_keys($classrooms));

    return [
        'name' => $name,
        'major' => $classrooms[$name],
    ];
}

}
