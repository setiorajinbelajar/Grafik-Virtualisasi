<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PerformaMahasiswa;
use Faker\Factory as Faker;


class MahasiswaSeeder extends Seeder
{

public function run()
{

$faker = Faker::create();


for($i=1;$i<=500;$i++){


$ipk = $faker->randomFloat(
2,
2,
4
);


$kehadiran = $faker->numberBetween(
60,
100
);


$sks = $faker->numberBetween(
80,
150
);



$status = (
$ipk >= 3 &&
$kehadiran >=75 &&
$sks>=120
)

?

'Lulus'

:

'Tidak Lulus';



PerformaMahasiswa::create([


'nama'=>$faker->name,

'semester'=>8,

'nilai'=>$faker->numberBetween(50,100),

'status'=>$status,


]);


}

}

}