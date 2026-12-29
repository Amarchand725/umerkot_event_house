<?php

namespace Database\Seeders;

use App\Models\Attachment;
use App\Models\Status;
use App\Modules\Blog\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $publishedStatusId = Status::query()->where('model', 'Blog')->where('name', 'published')->value('id');
        if (!$publishedStatusId) {
            throw new \RuntimeException('Seed Blog published status before website articles.');
        }

        $blogs = [
            ['title' => 'How to Start Planning a Memorable Wedding', 'description' => 'Begin with your guest list, venue, date and the atmosphere you want to create. A clear plan makes every next decision easier.', 'image_url' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=85'],
            ['title' => 'The Difference Great Lighting Makes', 'description' => 'Lighting can change the mood of a venue, highlight key details and help create a warm atmosphere for guests.', 'image_url' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=85'],
            ['title' => 'Your Event-Day Sound Checklist', 'description' => 'Think about microphones, music, speaker placement and a sound check before guests arrive.', 'image_url' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=85'],
        ];

        foreach ($blogs as $data) {
            $attachment = Attachment::withTrashed()->firstOrNew(['path' => $data['image_url']]);
            if ($attachment->trashed()) {
                $attachment->restore();
            }
            $attachment->fill(['title' => $data['title'], 'type' => 'image']);
            $attachment->save();

            $blog = Blog::withTrashed()->firstOrNew(['title' => $data['title']]);
            if ($blog->trashed()) {
                $blog->restore();
            }
            $blog->fill(['description' => $data['description'], 'status_id' => $publishedStatusId, 'attachment_id' => $attachment->id]);
            $blog->save();
        }
    }
}

