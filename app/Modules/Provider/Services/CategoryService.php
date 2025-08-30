<?php

namespace App\Modules\Provider\Services;

use App\Common\Bases\Service;
use App\Common\Exceptions\RepositoryException;
use App\Modules\Provider\Contracts\CategoryServiceContract;
use App\Modules\Provider\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CategoryService
 * @package App\Modules\Provider\Services
 */
class CategoryService extends Service implements CategoryServiceContract
{
    /**
     * @param CategoryRepository $categoryRepository
     */
    public function __construct(protected CategoryRepository $categoryRepository)
    {
    }

    /**
     * @return Collection
     * @throws RepositoryException
     */
    public function all(): Collection
    {
        return $this->categoryRepository->all();
    }
}
