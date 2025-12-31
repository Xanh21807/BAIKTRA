<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menuItems = [
            // Appetizers
            [
                'name' => 'Gỏi Cuốn',
                'description' => 'Fresh spring rolls with shrimp and pork',
                'category' => 'Appetizer',
                'price' => 45000,
                'preparation_time' => 10,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/goi-cuon.jpg',
                'rating' => 4.5,
            ],
            [
                'name' => 'Chả Giò',
                'description' => 'Crispy Vietnamese spring rolls',
                'category' => 'Appetizer',
                'price' => 50000,
                'preparation_time' => 15,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/cha-gio.jpg',
                'rating' => 4.7,
            ],
            [
                'name' => 'Gỏi Ngó Sen',
                'description' => 'Lotus root salad with shrimp',
                'category' => 'Appetizer',
                'price' => 55000,
                'preparation_time' => 12,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/goi-ngo-sen.jpg',
                'rating' => 4.3,
            ],
            
            // Soups
            [
                'name' => 'Phở Bò',
                'description' => 'Traditional Vietnamese beef noodle soup',
                'category' => 'Soup',
                'price' => 80000,
                'preparation_time' => 15,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/pho-bo.jpg',
                'rating' => 4.9,
            ],
            [
                'name' => 'Phở Gà',
                'description' => 'Chicken noodle soup',
                'category' => 'Soup',
                'price' => 75000,
                'preparation_time' => 15,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/pho-ga.jpg',
                'rating' => 4.6,
            ],
            [
                'name' => 'Bún Riêu',
                'description' => 'Crab and tomato noodle soup',
                'category' => 'Soup',
                'price' => 70000,
                'preparation_time' => 20,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/bun-rieu.jpg',
                'rating' => 4.4,
            ],
            
            // Main Course
            [
                'name' => 'Cơm Tấm Sườn',
                'description' => 'Broken rice with grilled pork chop',
                'category' => 'Main Course',
                'price' => 65000,
                'preparation_time' => 20,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/com-tam-suon.jpg',
                'rating' => 4.8,
            ],
            [
                'name' => 'Bún Bò Huế',
                'description' => 'Spicy beef noodle soup from Hue',
                'category' => 'Main Course',
                'price' => 75000,
                'preparation_time' => 25,
                'is_vegetarian' => false,
                'is_spicy' => true,
                'image_url' => 'https://example.com/bun-bo-hue.jpg',
                'rating' => 4.7,
            ],
            [
                'name' => 'Cơm Gà Xối Mỡ',
                'description' => 'Chicken rice with special sauce',
                'category' => 'Main Course',
                'price' => 70000,
                'preparation_time' => 18,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/com-ga.jpg',
                'rating' => 4.5,
            ],
            [
                'name' => 'Mì Xào Giòn',
                'description' => 'Crispy fried noodles with vegetables',
                'category' => 'Main Course',
                'price' => 68000,
                'preparation_time' => 15,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/mi-xao-gion.jpg',
                'rating' => 4.4,
            ],
            [
                'name' => 'Cơm Chiên Dương Châu',
                'description' => 'Yang Chow fried rice',
                'category' => 'Main Course',
                'price' => 60000,
                'preparation_time' => 12,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'image_url' => 'https://example.com/com-chien.jpg',
                'rating' => 4.3,
            ],
            [
                'name' => 'Đậu Hủ Xào Rau Củ',
                'description' => 'Stir-fried tofu with mixed vegetables',
                'category' => 'Main Course',
                'price' => 55000,
                'preparation_time' => 15,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/dau-hu-xao.jpg',
                'rating' => 4.2,
            ],
            
            // Desserts
            [
                'name' => 'Chè Ba Màu',
                'description' => 'Three-color dessert with beans and jelly',
                'category' => 'Dessert',
                'price' => 30000,
                'preparation_time' => 5,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/che-ba-mau.jpg',
                'rating' => 4.6,
            ],
            [
                'name' => 'Bánh Flan',
                'description' => 'Vietnamese caramel custard',
                'category' => 'Dessert',
                'price' => 25000,
                'preparation_time' => 5,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/banh-flan.jpg',
                'rating' => 4.4,
            ],
            [
                'name' => 'Chè Thái',
                'description' => 'Thai-style sweet dessert',
                'category' => 'Dessert',
                'price' => 35000,
                'preparation_time' => 5,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/che-thai.jpg',
                'rating' => 4.5,
            ],
            
            // Beverages
            [
                'name' => 'Cà Phê Sữa Đá',
                'description' => 'Vietnamese iced coffee with condensed milk',
                'category' => 'Beverage',
                'price' => 25000,
                'preparation_time' => 5,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/ca-phe-sua-da.jpg',
                'rating' => 4.8,
            ],
            [
                'name' => 'Trà Đá',
                'description' => 'Iced tea',
                'category' => 'Beverage',
                'price' => 10000,
                'preparation_time' => 3,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/tra-da.jpg',
                'rating' => 4.0,
            ],
            [
                'name' => 'Nước Chanh',
                'description' => 'Fresh lemonade',
                'category' => 'Beverage',
                'price' => 20000,
                'preparation_time' => 5,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/nuoc-chanh.jpg',
                'rating' => 4.3,
            ],
            [
                'name' => 'Sinh Tố Bơ',
                'description' => 'Avocado smoothie',
                'category' => 'Beverage',
                'price' => 35000,
                'preparation_time' => 5,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/sinh-to-bo.jpg',
                'rating' => 4.6,
            ],
            [
                'name' => 'Nước Dừa',
                'description' => 'Fresh coconut water',
                'category' => 'Beverage',
                'price' => 30000,
                'preparation_time' => 3,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'image_url' => 'https://example.com/nuoc-dua.jpg',
                'rating' => 4.7,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }
    }
}
