<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Audio;
use App\Models\Payment;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //   $users =User::factory(10)->create();
          
        Admin::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => bcrypt('123456'),
        ]);

        $mainCategories = Category::factory(3)->create();

        //  User::factory()->create([
        //     'first_name' => $faker->firstName,
        //     'last_name'  => $faker->lastName,
        // ]);




        // $mainCategories->each(function ($category) {
        //     Category::factory(2)->create([
        //         'parent_id' => $category->id,
        //     ]);
        // });


        $categories = Category::all();
        Audio::factory(15)->create([
            'category_id' => $categories->random()->id,
        ]);

        // إنشاء Payments مرتبطة بالـ Users
        // $users->each(function ($user) {
        //     Payment::factory(3)->create([
        //         'user_id' => $user->id,
        //     ]);
        // });
    }
}
