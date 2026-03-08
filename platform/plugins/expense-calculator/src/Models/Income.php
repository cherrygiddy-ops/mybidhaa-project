<?php

namespace Botble\ExpenseCalculator\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $table = 'incomes';
    protected $fillable = [
        'user_id', 'source', 'amount', 'currency', 'description', 'date', 'order_id'
    ];

    public function user()
    {
        return $this->belongsTo(\Botble\ACL\Models\User::class);
    }
} 