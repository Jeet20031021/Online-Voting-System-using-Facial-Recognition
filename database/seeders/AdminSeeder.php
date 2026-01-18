<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['email' => 'skaftabhossain00@gmail.com', 'pass' => 'aftab@423'],
            ['email' => 'palsanjana59@gmail.com', 'pass' => 'sanjana@422'],
            ['email' => 'suvamhazra2003@gmail.com', 'pass' => 'suvam@421'],
            ['email' => 'pr954790@gmail.com', 'pass' => 'priya@420'],
            ['email' => 'jahanaraakhtar3747@gmail.com', 'pass' => 'aftab@423'],
        ];

        foreach($data as $d){
            Admin::Create([
                'email' => $d['email'],
                'password' => $d['pass'],
            ]);
        }
    }
}
