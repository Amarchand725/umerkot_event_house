<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Modules\Customer\Models\Customer;
use App\Modules\Event\Models\Event;
use App\Modules\EventCategory\Models\EventCategory;
use App\Modules\Review\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviewStatusId = Status::query()
            ->where('model', 'Review')
            ->where('name', 'active')
            ->value('id');

        $categoryIds = EventCategory::query()->orderBy('id')->pluck('id')->all();

        if (!$reviewStatusId || empty($categoryIds)) {
            $this->command?->warn('ReviewSeeder skipped because Review status or Event Categories are missing.');
            return;
        }

        $samples = [
            ['name' => 'Ahmed Ali', 'email' => 'ahmed@example.com', 'phone' => '03001234567', 'rating' => 5, 'message' => 'The team handled every detail with care. Our family had a wonderful event.'],
            ['name' => 'Muhammad Asif', 'email' => 'asif@example.com', 'phone' => '03211234567', 'rating' => 5, 'message' => 'The venue looked beautiful and the service was smooth from start to finish.'],
            ['name' => 'Sajid Hussain', 'email' => 'sajid.hussain@example.com', 'phone' => '03331234568', 'rating' => 4, 'message' => 'The arrangements were on time and our guests were very comfortable.'],
            ['name' => 'Ayesha Memon', 'email' => 'ayesha.memon@example.com', 'phone' => '03011234568', 'rating' => 5, 'message' => 'A lovely experience. The staff were helpful and the decoration was excellent.'],
            ['name' => 'Imran Channa', 'email' => 'imran.channa@example.com', 'phone' => '03021234569', 'rating' => 4, 'message' => 'Good coordination and a well organized event. We would book again.'],
            ['name' => 'Sana Rajput', 'email' => 'sana.rajput@example.com', 'phone' => '03031234570', 'rating' => 5, 'message' => 'Everything came together exactly as planned. Thank you for making the day special.'],
            ['name' => 'Danish Samoon', 'email' => 'danish.samoon@example.com', 'phone' => '03041234571', 'rating' => 4, 'message' => 'Great food and friendly service. The event ran on schedule.'],
            ['name' => 'Zainab Solangi', 'email' => 'zainab.solangi@example.com', 'phone' => '03051234572', 'rating' => 5, 'message' => 'The team listened to what we wanted and delivered a memorable celebration.'],
            ['name' => 'Bilal Khoso', 'email' => 'bilal.khoso@example.com', 'phone' => '03061234573', 'rating' => 4, 'message' => 'The setup was clean, attractive, and ready before our guests arrived.'],
            ['name' => 'Hina Junejo', 'email' => 'hina.junejo@example.com', 'phone' => '03071234574', 'rating' => 5, 'message' => 'Professional service and a beautiful result. Our family appreciated the care.'],
        ];

        foreach ($samples as $index => $sample) {
            $customer = Customer::firstOrCreate(
                ['name' => $sample['name']],
                [
                    'email' => $sample['email'],
                    'phone' => $sample['phone'],
                    'address' => 'Umerkot, Sindh',
                ]
            );

            $eventNumber = sprintf('DEMO-REV-%04d', $index + 1);
            $event = Event::firstOrCreate(
                ['event_number' => $eventNumber],
                [
                    'customer_id' => $customer->id,
                    'event_category_id' => $categoryIds[$index % count($categoryIds)],
                    'start_date' => now()->subDays(30 - $index)->setTime(18, 0),
                    'end_date' => now()->subDays(30 - $index)->setTime(23, 0),
                    'venue' => 'Umerkot, Sindh',
                    'note' => 'Sample event created for the seeded customer review.',
                ]
            );

            Review::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'customer_id' => $customer->id,
                ],
                [
                    'rating' => $sample['rating'],
                    'message' => $sample['message'],
                    'status_id' => $reviewStatusId,
                ]
            );
        }
    }
}
