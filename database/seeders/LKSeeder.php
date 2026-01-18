<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\LK;

class LKSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = File::get(path:'C:\\Users\\User\\Desktop\\laravelproject\\Voting-app\\database\JSON\\stateCont.json');
        $val = json_decode($data);

        foreach($val as $d){
            LK::Create([
                'State_Name' => $d->state,
                'Constituency_Name' => $d->constituency_name,
                'Parlament_Constituency_Name' => $d->parliament_constituency,
            ]);
        }
    }
}
