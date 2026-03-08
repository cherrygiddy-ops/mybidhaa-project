<?php

namespace Botble\ExpenseCalculator\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'expense_categories';
    protected $fillable = [
        'name', 'type', 'user_id', 'color'
    ];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
} 