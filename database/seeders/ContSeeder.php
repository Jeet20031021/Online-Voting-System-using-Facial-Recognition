<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Constituency;

class ContSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = File::get(path:'C:\\Users\\User\\Desktop\\laravelproject\\Voting-app\\database\JSON\\cont.json');
        $val = json_decode($data);

        foreach($val as $d){
            Constituency::Create([
                "State_Name" => $d->state,
                "Constituency_Name" => $d->constituency_name,
            ]);
        }
    }
}
