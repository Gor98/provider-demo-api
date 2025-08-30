<?php

namespace App\Modules\Provider\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ProviderResource
 * @package App\Modules\Provider\Resources
 */
class ProviderResource extends JsonResource
{
    /**
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'logo_url' => $this->logo,
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
