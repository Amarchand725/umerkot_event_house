<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Modules\FrequentlyAskedQuestion\Models\FrequentlyAskedQuestion;
use Illuminate\Database\Seeder;

class FrequentlyAskedQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $activeStatusId = Status::query()->where('model', 'FrequentlyAskedQuestion')->where('name', 'active')->value('id');
        if (!$activeStatusId) {
            throw new \RuntimeException('Seed FAQ active status before website FAQs.');
        }

        $faqs = [
            ['question' => 'How early should I book my event?', 'answer' => 'We recommend contacting us as early as possible, especially for popular dates. Availability can be discussed when you share your event date.'],
            ['question' => 'Can I book only one service?', 'answer' => 'Yes. You can enquire about individual services such as stage decoration, sound, lighting or tent arrangements, subject to availability.'],
            ['question' => 'How is the package price calculated?', 'answer' => 'Pricing depends on your event date, venue, guest count, setup requirements and selected services. We provide a tailored quotation after discussing your needs.'],
            ['question' => 'Do you cover locations outside Umerkot?', 'answer' => 'Please share your event location with us. Our team can confirm service availability and any travel or setup arrangements.'],
        ];

        foreach ($faqs as $data) {
            $faq = FrequentlyAskedQuestion::withTrashed()->firstOrNew(['question' => $data['question']]);
            if ($faq->trashed()) {
                $faq->restore();
            }
            $faq->fill(['answer' => $data['answer'], 'status_id' => $activeStatusId]);
            $faq->save();
        }
    }
}
