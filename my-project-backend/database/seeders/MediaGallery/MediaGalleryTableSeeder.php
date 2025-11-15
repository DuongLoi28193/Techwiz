<?php

namespace Database\Seeders\MediaGallery;

use App\Models\Event;
use App\Models\MediaGallery;
use Illuminate\Database\Seeder;

class MediaGalleryTableSeeder extends Seeder
{
    public function run(): void
    {
        $mediaMap = [
            73 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'cultural_fusion_fest.jpg',
                'caption' => 'Cultural Fusion Fest 2025 – Celebration of Global Traditions',
                'department' => 'Student Affairs',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 3600,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
            74 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1535223289827-42f1e9919769?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'techfest_2025_banner.jpg',
                'caption' => 'National TechFest 2025 – Innovation and Startups Showcase',
                'department' => 'Engineering Faculty',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 4100,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
            75 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'sports_meet_2025.jpg',
                'caption' => 'Inter-College Sports Meet 2025 – Unity through Sports',
                'department' => 'Physical Education',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 3800,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
            76 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'annual_day_celebration.jpg',
                'caption' => 'Annual Day Function 2025 – Together We Achieve',
                'department' => 'Administration',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 3900,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
            77 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1581090700227-1e37b190418e?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'seminar_ai_future.jpg',
                'caption' => 'AI & Future Technologies Workshop 2025',
                'department' => 'Computer Science',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 3400,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
            78 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'intercollegiate_competition.jpg',
                'caption' => 'Intercollegiate Competition 2025 – Battle of Talents',
                'department' => 'Academic Affairs',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 3550,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
            79 => [[
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1200&q=80',
                'file_name' => 'art_fest_2025.jpg',
                'caption' => 'Art & Culture Week 2025 – Expressions of Youth',
                'department' => 'Fine Arts',
                'event_year' => 2025,
                'is_featured' => 1,
                'file_size' => 3650,
                'uploaded_by' => 1,
                'uploaded_on' => now(),
            ]],
        ];

        foreach ($mediaMap as $eventId => $items) {
            $event = Event::find($eventId);

            if ($event) {
                foreach ($items as $item) {
                    MediaGallery::create([
                        'event_id' => $event->event_id,
                        'file_type' => $item['file_type'],
                        'file_url' => $item['file_url'],
                        'file_name' => $item['file_name'],
                        'caption' => $item['caption'],
                        'department' => $item['department'] ?? $event->category,
                        'event_year' => $item['event_year'] ?? date('Y', strtotime($event->start_at)),
                        'is_featured' => $item['is_featured'],
                        'file_size' => $item['file_size'],
                        'uploaded_by' => $item['uploaded_by'],
                        'uploaded_on' => $item['uploaded_on'],
                    ]);
                }
            }
        }
    }
}
