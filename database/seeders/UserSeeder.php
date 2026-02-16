<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

         User::factory()->create([
            'name' => 'Anmar',
            'email' => 'librarianAnmar@example.com', 
            'password' => '123', 
             'role_id' => '1',

                       

        ]);

        User::factory()->create([
            'name' => 'saad',
            'email' => 'librariansaad@example.com',
            'role_id' => '1',

        ]);

         User::factory()->create([
            'name' => 'Lara',
            'email' => 'userLara@example.com',

        ]);

         
     
    }
}
