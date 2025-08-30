<?php

namespace App\Modules\Provider\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Interface ProviderServiceContract
 * @package App\Modules\Provider\Contracts
 */
interface CategoryServiceContract
{
    /**
     * @return Collection
     */
    public function all(): Collection;
}
