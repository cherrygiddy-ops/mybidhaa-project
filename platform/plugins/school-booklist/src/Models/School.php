<?php

namespace Botble\SchoolBooklist\Models;

use Botble\Base\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends BaseModel
{
    protected $table = 'schools';

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'location',
        'contact',
        'description',
        'status',
        'order',
    ];

    public function grades(): HasMany
    {
        return $this->hasMany(SchoolGrade::class)->orderBy('order');
    }
}
