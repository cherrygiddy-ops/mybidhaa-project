<?php

namespace Botble\ExpenseCalculator\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $table = 'expenses';
    protected $fillable = [
        'user_id', 'category_id', 'amount', 'currency', 'payment_method', 'receipt', 'description', 'date'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function user()
    {
        return $this->belongsTo(\Botble\ACL\Models\User::class);
    }
} 