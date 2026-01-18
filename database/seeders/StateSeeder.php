<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\State;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = File::get(path:'C:\\Users\\User\\Desktop\\laravelproject\\Voting-app\\database\JSON\\states.json');
        $val = json_decode($data);

        foreach($val as $d){
            State::Create([
                'State_Name' => $d->state,
                'Is_Union_Territory' => $d->is_union_territory,
            ]);
        }
    }
}
