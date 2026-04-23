<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $outerwear = Category::where('slug', 'outerwear')->first();
        $knitwear = Category::where('slug', 'knitwear')->first();
        $footwear = Category::where('slug', 'footwear')->first();
        $accessories = Category::where('slug', 'accessories')->first();

        // --- Outerwear ---
        $p1 = Product::create([
            'category_id' => $outerwear->id,
            'name' => 'The Classic Trench',
            'slug' => Str::slug('The Classic Trench'),
            'description' => '<p>A masterpiece of tailoring, the Classic Trench Coat is designed for transitional weather. Cut from durable, water-resistant gabardine.</p>',
            'base_price' => 24500,
            'sku' => 'TCT-001',
            'is_active' => true,
            'is_featured' => true,
            'published_at' => now(),
        ]);
        try {
            $p1->addMediaFromUrl('https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createSizes($p1, 'TCT-001');

        $p2 = Product::create([
            'category_id' => $outerwear->id,
            'name' => 'Cashmere Overcoat',
            'slug' => Str::slug('Cashmere Overcoat'),
            'description' => '<p>The ultimate in winter luxury. Our Cashmere Overcoat features a soft-shoulder design and a slightly oversized fit for effortless elegance.</p>',
            'base_price' => 85000,
            'sku' => 'COC-002',
            'is_active' => true,
            'is_featured' => true,
            'published_at' => now(),
        ]);
        try {
            $p2->addMediaFromUrl('https://images.unsplash.com/photo-1539533377285-33ecb1836ff1?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createSizes($p2, 'COC-002');

        // --- Knitwear ---
        $p3 = Product::create([
            'category_id' => $knitwear->id,
            'name' => 'Merino Wool Turtleneck',
            'slug' => Str::slug('Merino Wool Turtleneck'),
            'description' => '<p>Woven from 100% ultra-fine Merino wool, this turtleneck sweater offers exceptional warmth without the bulk.</p>',
            'base_price' => 12000,
            'sku' => 'MWT-003',
            'is_active' => true,
            'is_featured' => true,
            'published_at' => now(),
        ]);
        try {
            $p3->addMediaFromUrl('https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createColors($p3, 'MWT-003', ['Onyx Black', 'Ivory White', 'Navy Blue']);

        $p4 = Product::create([
            'category_id' => $knitwear->id,
            'name' => 'Ribbed Silk Cardigan',
            'slug' => Str::slug('Ribbed Silk Cardigan'),
            'description' => '<p>A refined take on the classic cardigan, crafted from a premium silk and cotton blend for a subtle sheen and incredible softness.</p>',
            'base_price' => 18500,
            'sku' => 'RSC-004',
            'is_active' => true,
            'is_featured' => false,
            'published_at' => now(),
        ]);
        try {
            $p4->addMediaFromUrl('https://images.unsplash.com/photo-1434389677669-e08b492d109b?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createColors($p4, 'RSC-004', ['Sage Green', 'Sand Beige']);

        // --- Footwear ---
        $p5 = Product::create([
            'category_id' => $footwear->id,
            'name' => 'Leather Chelsea Boots',
            'slug' => Str::slug('Leather Chelsea Boots'),
            'description' => '<p>Handmade in Italy from supple full-grain leather, featuring a durable Goodyear welted sole.</p>',
            'base_price' => 31000,
            'sku' => 'LCB-005',
            'is_active' => true,
            'is_featured' => true,
            'published_at' => now(),
        ]);
        try {
            $p5->addMediaFromUrl('https://images.unsplash.com/photo-1638247025967-b4e38f787b76?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createSizes($p5, 'LCB-005', ['US 9', 'US 10', 'US 11']);

        $p6 = Product::create([
            'category_id' => $footwear->id,
            'name' => 'Suede Penny Loafers',
            'slug' => Str::slug('Suede Penny Loafers'),
            'description' => '<p>A casual classic. These loafers are crafted from premium British suede with a flexible unlined construction for immediate comfort.</p>',
            'base_price' => 21000,
            'sku' => 'SPL-006',
            'is_active' => true,
            'is_featured' => false,
            'published_at' => now(),
        ]);
        try {
            $p6->addMediaFromUrl('https://images.unsplash.com/photo-1533867617858-e7b97e060509?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createSizes($p6, 'SPL-006', ['US 8', 'US 9', 'US 10']);

        // --- Accessories ---
        $p7 = Product::create([
            'category_id' => $accessories->id,
            'name' => 'Full-Grain Leather Belt',
            'slug' => Str::slug('Full-Grain Leather Belt'),
            'description' => '<p>A wardrobe essential. Cut from a single piece of full-grain vegetable-tanned leather with a brushed brass buckle.</p>',
            'base_price' => 6500,
            'sku' => 'FGL-007',
            'is_active' => true,
            'is_featured' => false,
            'published_at' => now(),
        ]);
        try {
            $p7->addMediaFromUrl('https://images.unsplash.com/photo-1554992229-234e626e2e28?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
        $this->createColors($p7, 'FGL-007', ['Dark Brown', 'Black']);

        $p8 = Product::create([
            'category_id' => $accessories->id,
            'name' => 'Silk Pocket Square',
            'slug' => Str::slug('Silk Pocket Square'),
            'description' => '<p>Add a touch of flair to your blazer. Hand-rolled edges and a subtle geometric pattern.</p>',
            'base_price' => 4500,
            'sku' => 'SPS-008',
            'is_active' => true,
            'is_featured' => false,
            'published_at' => now(),
        ]);
        try {
            $p8->addMediaFromUrl('https://images.unsplash.com/photo-1598532163257-ae3c6b2524b6?w=800')->toMediaCollection('gallery');
        } catch (\Exception $e) {}
    }

    private function createSizes($product, $baseSku, $sizes = ['Small', 'Medium', 'Large'])
    {
        foreach ($sizes as $size) {
            ProductVariation::create([
                'product_id' => $product->id,
                'name' => $size,
                'attributes' => ['Size' => $size],
                'sku' => $baseSku . '-' . Str::slug($size),
                'stock_quantity' => rand(5, 20),
            ]);
        }
    }

    private function createColors($product, $baseSku, $colors)
    {
        foreach ($colors as $color) {
            ProductVariation::create([
                'product_id' => $product->id,
                'name' => $color,
                'attributes' => ['Color' => $color],
                'sku' => $baseSku . '-' . Str::slug($color),
                'stock_quantity' => rand(5, 20),
            ]);
        }
    }
}
