<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('mediguide.facilities', []) as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['external_id' => $facility['id']],
                [
                    'name' => $facility['name'],
                    'city' => $facility['city'],
                    'type' => $facility['type'],
                    'wait_time' => $facility['wait_time'],
                    'insurance' => $facility['insurance'],
                    'description' => $facility['description'],
                    'specialties' => $facility['specialties'],
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
