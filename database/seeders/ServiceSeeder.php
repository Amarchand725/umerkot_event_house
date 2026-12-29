<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Modules\Service\Models\Service;
use App\Modules\Unit\Models\Unit;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $activeStatusId = Status::query()->where('model', 'Service')->where('name', 'active')->value('id');
        if (!$activeStatusId) {
            throw new \RuntimeException('Seed Service active status before website services.');
        }

        $services = [
            ['name' => 'Stage Decoration', 'description' => 'Stage backdrops, decorative elements and styling that create a beautiful focal point.', 'price' => 25000, 'unit' => 'Event'],
            ['name' => 'Sound System', 'description' => 'Audio equipment and sound arrangements for speeches, music and celebrations.', 'price' => 15000, 'unit' => 'Event'],
            ['name' => 'Lighting Setup', 'description' => 'Ambient and decorative lighting to transform your venue and create the right mood.', 'price' => 12000, 'unit' => 'Event'],
            ['name' => 'Tent Services', 'description' => 'Tent and venue setup options for gatherings, weddings and outdoor events.', 'price' => 0, 'unit' => 'Event'],
            ['name' => 'Event Planning', 'description' => 'Planning support, timelines, coordination and help managing event details.', 'price' => 0, 'unit' => 'Event'],
            ['name' => 'Complete Event Setup', 'description' => 'Combine services into one coordinated solution based on your requirements.', 'price' => 0, 'unit' => 'Event'],
        ];

        foreach ($services as $data) {
            $service = Service::withTrashed()->firstOrNew(['name' => $data['name']]);
            if ($service->trashed()) {
                $service->restore();
            }
            $service->fill([
                'description' => $data['description'],
                'price' => $data['price'],
                'unit_id' => Unit::query()->where('name', $data['unit'])->value('id'),
                'status_id' => $activeStatusId,
            ]);
            $service->save();
        }
    }
}
