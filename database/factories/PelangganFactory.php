<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggan>
 */
class PelangganFactory extends Factory
{
    protected $model = Pelanggan::class;

    public function definition(): array
    {
        $faker = fake('id_ID');

        return [
            'nama_pelanggan' => $faker->name(),
            'no_hp' => '08' . $faker->numerify('##-####-####'),
            'alamat' => $faker->streetAddress() . ', ' . $faker->randomElement([
                'Yogyakarta', 'Sleman', 'Bantul', 'Kebumen',
            ]),
        ];
    }
}
