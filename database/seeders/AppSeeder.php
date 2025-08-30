<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\User;
use App\Modules\Provider\Models\Category;
use App\Modules\Provider\Models\Provider;
use Illuminate\Database\Seeder;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create();
        Category::factory(5)
            ->has(Provider::factory()->count(10))
            ->create();
    }
}
