<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('username', 'test')->first();

        Contact::create([
            'first_name' => 'irfan',
            'last_name' => 'nur',
            'email' => 'irfan@gmail.com',
            'phone' => '1234567890',
            'user_id' => $user->id
        ]);
    }
}
