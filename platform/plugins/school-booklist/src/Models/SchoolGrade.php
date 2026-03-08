<?php

namespace Botble\SchoolBooklist\Models;

use Botble\Base\Models\BaseModel;
use Botble\Ecommerce\Models\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SchoolGrade extends BaseModel
{
    protected $table = 'school_grades';

    protected $fillable = [
        'school_id',
        'name',
        'slug',
        'order',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'school_grade_products',
            'grade_id',
            'product_id'
        )
        ->withPivot('school_id', 'quantity')
        ->withTimestamps();
    }
}
