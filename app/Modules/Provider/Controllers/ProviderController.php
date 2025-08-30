<?php

namespace App\Modules\Provider\Controllers;

use App\Common\Bases\Controller;
use App\Common\Tools\APIResponse;
use App\Modules\Provider\Contracts\ProviderServiceContract;
use App\Modules\Provider\Models\Provider;
use App\Modules\Provider\Requests\ProviderRequest;
use App\Modules\Provider\Resources\ProviderResource;
use Illuminate\Http\JsonResponse;

/**
 * Class ProviderController
 * @package App\Modules\Provider\Controllers
 */
class ProviderController extends Controller
{
    /**
     * @param ProviderServiceContract $providerService
     */
    public function __construct(protected ProviderServiceContract $providerService)
    {
    }

    /**
     * @param Provider $provider
     * @return JsonResponse
     */
    public function show(Provider $provider): JsonResponse
    {
        return APIResponse::successResponse(new ProviderResource($provider->load('category')));
    }

    /**
     * @param ProviderRequest $request
     * @return JsonResponse
     */
    public function all(ProviderRequest $request): JsonResponse
    {
        return APIResponse::collectionResponse(ProviderResource::collection($this->providerService->all($request)));
    }
}
