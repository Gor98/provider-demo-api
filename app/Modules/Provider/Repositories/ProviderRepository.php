<?php

namespace App\Modules\Provider\Repositories;

use App\Common\Bases\Repository;
use App\Modules\Provider\Models\Provider;

/**
 * Class ProviderRepository
 * @package App\Modules\Provider\Repositories
 */
class ProviderRepository extends Repository
{
    /**
     * @var array
     */
    protected array $fillable = [
        'name',
        'description',
        'logo',
        'category_id'
    ];

    /**
     * @return string
     */
    protected function model(): string
    {
        return Provider::class;
    }
}
