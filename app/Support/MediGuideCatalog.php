<?php

namespace App\Support;

use App\Models\Facility;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;

class MediGuideCatalog
{
    public function landingPage(): array
    {
        return array_merge($this->basePageData(), [
            'stats'        => config('mediguide.stats', []),
            'impact'       => config('mediguide.impact', []),
            'services'     => $this->services(),
            'journey'      => config('mediguide.journey', []),
            'metrics'      => config('mediguide.metrics', []),
            'support'      => config('mediguide.support', []),
            'facilities'   => $this->facilities(),
            'testimonials'  => config('mediguide.testimonials', []),
            'partners'      => config('mediguide.partners', []),
            'inquiryTypes'  => config('mediguide.inquiry_types', []),
            'contact'       => config('mediguide.contact', []),
        ]);
    }

    public function aboutPage(): array
    {
        return array_merge($this->basePageData(), [
            'stats'      => config('mediguide.stats', []),
            'story'      => config('mediguide.about_story', []),
            'principles' => config('mediguide.about_principles', []),
            'support'    => config('mediguide.support', []),
            'values'     => config('mediguide.values', []),
            'team'       => config('mediguide.team', []),
        ]);
    }

    public function servicesPage(): array
    {
        return array_merge($this->basePageData(), [
            'services' => $this->services(),
            'metrics' => config('mediguide.metrics', []),
            'journey' => config('mediguide.journey', []),
        ]);
    }

    public function facilitiesPage(): array
    {
        $facilities = $this->facilities();

        return array_merge($this->basePageData(), [
            'facilities' => $facilities,
            'citySummaries' => $this->citySummaries($facilities),
            'support' => config('mediguide.support', []),
        ]);
    }

    public function contactPage(): array
    {
        return array_merge($this->basePageData(), [
            'services' => $this->services(),
            'facilities' => $this->facilities(),
            'inquiryTypes' => config('mediguide.inquiry_types', []),
            'contactHighlights' => config('mediguide.contact_highlights', []),
        ]);
    }

    public function basePageData(): array
    {
        return [
            'navigation' => config('mediguide.navigation', []),
            'contact' => config('mediguide.contact', []),
        ];
    }

    public function paymentPage(): array
    {
        return array_merge($this->basePageData(), [
            'packages'    => config('mediguide.service_packages', []),
            'paymentInfo' => config('mediguide.payment_info', []),
        ]);
    }

    protected function services(): array
    {
        if (! $this->canUseTable('services')) {
            return config('mediguide.services', []);
        }

        $services = Service::query()
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        if ($services->isEmpty()) {
            return config('mediguide.services', []);
        }

        return $services
            ->map(fn (Service $service): array => [
                'id' => $service->id,
                'slug' => $service->slug,
                'title' => $service->title,
                'description' => $service->description,
                'availability' => $service->availability,
                'highlights' => $service->highlights ?? [],
            ])
            ->all();
    }

    protected function facilities(): array
    {
        if (! $this->canUseTable('facilities')) {
            return config('mediguide.facilities', []);
        }

        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        if ($facilities->isEmpty()) {
            return config('mediguide.facilities', []);
        }

        return $facilities
            ->map(fn (Facility $facility): array => [
                'id_numeric' => $facility->id,
                'id' => $facility->external_id,
                'name' => $facility->name,
                'city' => $facility->city,
                'type' => $facility->type,
                'wait_time' => $facility->wait_time,
                'insurance' => $facility->insurance,
                'description' => $facility->description,
                'specialties' => $facility->specialties ?? [],
                'image' => '/images/facilities/' . $facility->external_id . '.jpg',
            ])
            ->all();
    }

    protected function citySummaries(array $facilities): array
    {
        $summary = [];

        foreach ($facilities as $facility) {
            $city = $facility['city'];

            if (! isset($summary[$city])) {
                $summary[$city] = [
                    'city' => $city,
                    'count' => 0,
                    'types' => [],
                ];
            }

            $summary[$city]['count']++;
            $summary[$city]['types'][$facility['type']] = true;
        }

        return array_values(array_map(
            fn (array $item): array => [
                'city' => $item['city'],
                'count' => $item['count'],
                'types' => implode(', ', array_keys($item['types'])),
            ],
            $summary
        ));
    }

    protected function canUseTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable) {
            return false;
        }
    }
}
