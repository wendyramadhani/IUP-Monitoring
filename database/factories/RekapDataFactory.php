<?php

namespace Database\Factories;

use App\Models\RekapData;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RekapData>
 */
class RekapDataFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = RekapData::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisProgramList = ['Magang', 'Studi Independen', 'Pertukaran Pelajar', 'Riset'];

        return [
            'nrp' => $this->faker->unique()->numerify('10########'),
            'nama_mahasiswa' => $this->faker->name(),
            'department_id' => \App\Models\Department::inRandomOrder()->first()->id,
            'nama_program' => $this->faker->sentence(3),
            'jenis_program' => $this->faker->randomElement($jenisProgramList),
            'universitas_mitra' => $this->faker->company() . ' University',
        ];
    }
}
