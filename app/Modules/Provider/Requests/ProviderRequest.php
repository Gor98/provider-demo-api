<?php

namespace App\Modules\Provider\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class ProviderRequest
 * @package App\Modules\Provider\Requests
 */
class ProviderRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'orderType' =>  'sometimes|in:asc,desc',
            'orderBy' =>  'sometimes|in:id,created_at',
            'perPage' =>  'sometimes|numeric',
            'page' =>  'sometimes|numeric',
            'byCategory' =>  'sometimes|exists:categories,id',
            ];
    }
}
