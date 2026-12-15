<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{       
        // protegendo atribuição em massa
        protected $fillable = [
        'title',
        'description',
        'due_date',
        'status',
    ];

    // fazer o eloquent tratar como data
    protected $casts = [
        'due_date' => 'date',
    ];
}
