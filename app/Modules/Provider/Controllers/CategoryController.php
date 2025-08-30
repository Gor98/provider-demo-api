<?php

namespace App\Modules\Provider\Controllers;

use App\Common\Bases\Controller;
use App\Common\Tools\APIResponse;
use App\Modules\Provider\Contracts\CategoryServiceContract;
use App\Modules\Provider\Resources\CategoryResource;
use Illuminate\Http\JsonResponse;

/**
 * Class CategoryController
 * @package App\Modules\Provider\Controllers
 */
class CategoryController extends Controller
{
    /**
     * @param CategoryServiceContract $categoryService
     */
    public function __construct(protected CategoryServiceContract $categoryService)
    {
    }

    /**
     * @return JsonResponse
     */
    public function all(): JsonResponse
    {
        return APIResponse::successResponse(CategoryResource::collection($this->categoryService->all()));
    }
}
