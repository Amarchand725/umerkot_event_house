<?php

namespace Database\Seeders;

use App\Models\PackageItem;
use App\Models\Status;
use App\Modules\Package\Models\Package;
use App\Modules\Service\Models\Service;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $activeStatusId = Status::query()->where('model', 'Package')->where('name', 'active')->value('id');
        if (!$activeStatusId) {
            throw new \RuntimeException('Seed Package active status before website packages.');
        }

        $packages = [
            [
                'name' => 'Silver',
                'subtitle' => 'Essential',
                'featured' => false,
                'description' => 'A flexible package tailored to your celebration.',
                'features' => [
                    'Basic event setup',
                    'Standard stage arrangement',
                    'Essential sound system',
                    'Basic lighting',
                ],
                'service_names' => ['Complete Event Setup', 'Stage Decoration', 'Sound System', 'Lighting Setup'],
            ],
            [
                'name' => 'Gold',
                'subtitle' => 'Most Popular',
                'featured' => true,
                'description' => 'A flexible package tailored to your celebration.',
                'features' => [
                    'Enhanced stage decoration',
                    'Sound and lighting setup',
                    'Tent arrangement options',
                    'Event planning support',
                ],
                'service_names' => ['Stage Decoration', 'Sound System', 'Lighting Setup', 'Tent Services', 'Event Planning'],
            ],
            [
                'name' => 'Platinum',
                'subtitle' => 'Premium',
                'featured' => false,
                'description' => 'A flexible package tailored to your celebration.',
                'features' => [
                    'Premium stage and venue styling',
                    'Complete sound and lighting',
                    'Full tent setup options',
                    'Dedicated event coordination',
                ],
                'service_names' => ['Stage Decoration', 'Sound System', 'Lighting Setup', 'Tent Services', 'Event Planning', 'Complete Event Setup'],
            ],
        ];

        foreach ($packages as $data) {
            $package = Package::withTrashed()->firstOrNew(['name' => $data['name']]);
            if ($package->trashed()) {
                $package->restore();
            }
            $package->fill([
                'subtitle' => $data['subtitle'],
                'featured' => $data['featured'],
                'features' => $data['features'],
                'price' => 0,
                'discount' => 0,
                'description' => $data['description'],
                'status_id' => $activeStatusId,
            ]);
            $package->save();

            foreach ($data['service_names'] as $serviceName) {
                $service = Service::query()->where('name', $serviceName)->first();
                if (!$service) {
                    continue;
                }
                $item = PackageItem::withTrashed()->firstOrNew(['package_id' => $package->id, 'service_id' => $service->id]);
                if ($item->trashed()) {
                    $item->restore();
                }
                $item->fill(['inventory_item_id' => null, 'quantity' => 1, 'unit_price' => 0, 'subtotal' => 0]);
                $item->save();
            }
        }
    }
}
