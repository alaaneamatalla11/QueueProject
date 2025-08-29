<?php

namespace Database\Seeders;
use App\Models\Subscriber;
use Illuminate\Support\Str;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subs = [];
        for ($i = 1; $i <= 500; $i++) {
            $subs[] = [
                'email' => "user{$i}@example.com",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        Subscriber::insert($subs);
    }
}
