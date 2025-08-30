<?php

namespace App\Modules\Provider\Contracts;

use App\Modules\Provider\Requests\ProviderRequest;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface ProviderServiceContract
 * @package App\Modules\Provider\Contracts
 */
interface ProviderServiceContract
{
    /**
     * @param ProviderRequest $request
     * @return LengthAwarePaginator
     */
    public function all(ProviderRequest $request): LengthAwarePaginator;
}
