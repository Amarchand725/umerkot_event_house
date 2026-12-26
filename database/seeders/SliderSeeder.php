<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Modules\Slider\Models\Slider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $activeStatusId = Status::where('name', 'active')->value('id');

        $sliders = [
            [
                'attachment_id' => 1,
                'title' => 'Make Your Moments Unforgettable.',
                'sub_title' => 'Umerkot Events • Plan. Celebrate. Remember.',
                'description' => 'From elegant stages to beautiful lighting and complete event planning, we bring your celebration to life',
            ],
            [
                'attachment_id' => 2,
                'title' => 'Beautiful details. Perfect celebrations.',
                'sub_title' => 'Every Celebration Deserves <span>
                                Something Special.
                                </span>',
                'description' => 'A trusted event partner for weddings, birthdays, engagements and special occasions.',
            ],
            [
                'attachment_id' => 3,
                'title' => 'One team. Every detail.',
                'sub_title' => 'Your Event, Our
                                <span>
                                Passion.
                                </span>',
                'description' => 'Sound, lighting, tent, stage and event coordination — all in one place.',
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::updateOrCreate(
                ['title' => $slider['title']],
                [
                    'status_id' => $activeStatusId,
                    'attachment_id' => $slider['attachment_id'],
                    'sub_title' => $slider['sub_title'],
                    'description' => $slider['description'],
                ]
            );
        }
    }
}