<?php

namespace App\Modules\Provider\Repositories;

use App\Common\Bases\Repository;
use App\Modules\Provider\Models\Category;

/**
 * Class CategoryRepository
 * @package App\Modules\Provider\Repositories
 */
class CategoryRepository extends Repository
{
    /**
     * @var array
     */
    protected array $fillable = [
        'name',
    ];

    /**
     * @return string
     */
    protected function model(): string
    {
        return Category::class;
    }
}
