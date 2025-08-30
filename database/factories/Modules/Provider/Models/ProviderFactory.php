<?php

namespace Database\Factories\Modules\Provider\Models;

use App\Modules\Provider\Models\Category;
use App\Modules\Provider\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ProviderFactory
 * @package Database\Factories
 */
class ProviderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Provider::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->sentence(10),
            'logo' => $this->faker->imageUrl(200, 200, 'business', true, 'logo'),
            'category_id' => Category::factory()
        ];
    }
}
