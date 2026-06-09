<?php

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::create([
            'name' => 'Super',
            'email' => 'super@mail.com',
            'phone_number' => '01620327185',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
            'user_type' => 'super',
        ]);
    }
}
