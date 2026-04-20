<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("users")->insert()([
            'name'=> "admin2",
            'email'=> "admin2@fmail.com",
            'nisn'=> "000000002",
            'role'=> 'admin',
            'password'=> Hash::make('admin11111'),
        ]);
    }
}
