<?php

namespace App\Modules\Provider\Services;

use App\Common\Bases\Service;
use App\Common\Exceptions\RepositoryException;
use App\Modules\Provider\Contracts\ProviderServiceContract;
use App\Modules\Provider\Repositories\ProviderRepository;
use App\Modules\Provider\Requests\ProviderRequest;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ProviderService
 * @package App\Modules\Provider\Services
 */
class ProviderService extends Service implements ProviderServiceContract
{
    /**
     * @param ProviderRepository $providerRepository
     */
    public function __construct(protected ProviderRepository $providerRepository)
    {
    }

    /**
     * @param ProviderRequest $request
     * @return LengthAwarePaginator
     * @throws RepositoryException
     */
    public function all(ProviderRequest $request): LengthAwarePaginator
    {
        return $this->providerRepository->sortPaginate(
            ['byCategory' => $request->input('byCategory')],
            ['category'],
            $request->only(['orderType', 'orderBy', 'perPage'])
        );
    }
}
