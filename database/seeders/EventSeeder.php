<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('events')->truncate();

        $events = [
            [
                'user_id' => 1,
                'title' => 'Event 1',
                'description' => 'Description 1',
                'date' => '2026-02-28',
                'price' => 150000.00,
                'quota' => 100,
            ],
            [
                'user_id' => 1,
                'title' => 'Event 2',
                'description' => 'Description 2',
                'date' => '2026-01-20',
                'price' => 250000.00,
                'quota' => 200,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        Schema::enableForeignKeyConstraints();
        
    }
}
