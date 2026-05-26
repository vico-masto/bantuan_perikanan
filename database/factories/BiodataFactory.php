<?php

namespace Database\Factories;
use App\Models\Biodata;
use Illuminate\Database\Eloquent\Factories\Factory;

class BiodataFactory extends Factory
{
    protected $model = Biodata::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nik' => mt_rand(1000000000,99999999999),
            'nama' => $this->faker->lastNameMale ,
            'tempat_lahir' => $this->faker->city,
            'tanggal_lahir' => mt_rand(1980,2010). '-' . mt_rand(01, 5) . '-' . mt_rand(01, 30),

            // 'email' => $this->faker->unique()->safeEmail,
            // 'rekening' => mt_rand(1000000000,99999999999),

            'alamat' => $this->faker->streetPrefix .'-'. $this->faker->street,
            // 'alamat' => $this->faker->streetAddress.'-'.$this->faker->city.'-'.$this->faker->postcode
            // .'-'.$this->faker->stateAbbr,
            'kecamatan' => mt_rand(1,4),
            'desa' => mt_rand(1,72),
            'hp' =>'08'. mt_rand(1000000000,9999999999),
            'foto' => '202303102023-01-24_122345618.JPG',
            'kusuka' => mt_rand(1000000000,99999999999),
            'jenis' => $this->faker->randomElement(['Perorangan','Kelompok']),
            'role_bio' => $this->faker->randomElement(['tangkap','budi_daya','pengolahan'])
        ];
    }
}
