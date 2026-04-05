<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('mediguide.services', []) as $index => $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                [
                    'title' => $service['title'],
                    'description' => $service['description'],
                    'availability' => $service['availability'],
                    'highlights' => $service['highlights'],
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
