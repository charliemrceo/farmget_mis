<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    {
        Role::create([
            'name'=>'FARMER',
            'description'=>'This is an farmer role.'

        ]);
        Role::create([
            'name'=>'CUSTOMER',
            'description'=>'This is a customer role.'
        ]);
    }
    }
}
