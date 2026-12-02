<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $fillable = [
        'signatory_type',
        'first_position',
        'first_name',
        'second_position',
        'second_name',
        'effective_date',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
