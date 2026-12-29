<?php

namespace Database\Seeders;

use App\Models\Attachment;
use App\Models\Status;
use App\Modules\Slider\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $activeStatusId = Status::query()->where('model', 'Slider')->where('name', 'active')->value('id');
        if (!$activeStatusId) {
            throw new \RuntimeException('Seed Slider active status before website sliders.');
        }

        $slides = [
            ['title' => 'Make Your Moments Unforgettable.', 'sub_title' => 'Umerkot Events • Plan. Celebrate. Remember.', 'description' => 'From elegant stages to beautiful lighting and complete event planning, we bring your celebration to life.', 'image_url' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=2000&q=85'],
            ['title' => 'Every Celebration Deserves Something Special.', 'sub_title' => 'Beautiful details. Perfect celebrations.', 'description' => 'A trusted event partner for weddings, birthdays, engagements and special occasions.', 'image_url' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=2000&q=85'],
            ['title' => 'Your Event, Our Passion.', 'sub_title' => 'One team. Every detail.', 'description' => 'Sound, lighting, tent, stage and event coordination — all in one place.', 'image_url' => 'https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=2000&q=85'],
        ];

        foreach ($slides as $data) {
            $attachment = Attachment::withTrashed()->firstOrNew(['path' => $data['image_url']]);
            if ($attachment->trashed()) {
                $attachment->restore();
            }
            $attachment->fill(['title' => $data['title'], 'type' => 'image']);
            $attachment->save();

            $slider = Slider::withTrashed()->firstOrNew(['title' => $data['title']]);
            if ($slider->trashed()) {
                $slider->restore();
            }
            $slider->fill([
                'sub_title' => $data['sub_title'],
                'description' => $data['description'],
                'status_id' => $activeStatusId,
                'attachment_id' => $attachment->id,
            ]);
            $slider->save();
        }
    }
}
