<?php

namespace App\Modules\Provider\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;


/**
 * Class Provider
 * @package App\Modules\Provider\Models
 */
class Provider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'logo',
        'category_id'
    ];

    /**
     * @return BelongsTo
     */
    public function category() :BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @param $query
     * @param $categoryId
     * @return mixed
     */
    public function scopeByCategory($query, $categoryId = null): mixed
    {
        if ($categoryId) {
            return $query->where('category_id', $categoryId);
        }

        return $query;
    }
}

