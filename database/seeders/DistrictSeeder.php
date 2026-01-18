<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = File::get(path:'C:\\Users\\User\\Desktop\\laravelproject\\Voting-app\\database\JSON\\districts.json');
        $val = json_decode($data);

        foreach($val as $d){
            District::Create([
                "Dist_Name" => $d->DIST_name,
                "State_Name" => $d->state_name,
            ]);
        }
    }
}
