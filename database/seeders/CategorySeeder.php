<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Kue Ulang Tahun', 'description' => 'Kue untuk perayaan ulang tahun'],
            ['name' => 'Cupcake', 'description' => 'Kue mini yang lucu dan manis'],
            ['name' => 'Kue Kering', 'description' => 'Aneka kue kering untuk cemilan'],
            ['name' => 'Wedding Cake', 'description' => 'Kue untuk pernikahan'],
            ['name' => 'Donat', 'description' => 'Donat segar dengan berbagai topping'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}