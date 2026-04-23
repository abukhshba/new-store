<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Outerwear',
                'description' => 'Sophisticated coats, trenches, and jackets for every season.',
                'image' => 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
            ],
            [
                'name' => 'Knitwear',
                'description' => 'Luxurious merino, cashmere, and wool sweaters and cardigans.',
                'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
            ],
            [
                'name' => 'Footwear',
                'description' => 'Handcrafted leather boots, loafers, and formal shoes.',
                'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
            ],
            [
                'name' => 'Accessories',
                'description' => 'Timeless belts, scarves, and leather goods to complete your look.',
                'image' => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
            ],
            [
                'name' => 'Suits & Blazers',
                'description' => 'Impeccably tailored suits and blazers for the modern professional.',
                'image' => 'https://images.unsplash.com/photo-1594932224828-b4b059b6f68c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
            ],
        ];

        foreach ($categories as $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active' => true,
            ]);

            try {
                $category->addMediaFromUrl($cat['image'])
                    ->toMediaCollection('gallery');
            } catch (\Exception $e) {
                // Skip if image download fails
            }
        }
    }
}
