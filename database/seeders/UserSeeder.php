<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('users')->truncate();

        $users = [
            [
                'name' => 'Organizer 1',
                'email' => 'organizer@gmail.com',
                'password' => Hash::make('organizer123'),
                'role' => 'organizer',
            ],
            [
                'name' => 'User 1',
                'email' => 'user@gmail.com',
                'password' => Hash::make('user123'),
                'role' => 'attendee',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        Schema::enableForeignKeyConstraints();
    }
}
