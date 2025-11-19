<?php

namespace Acme\MassActions\Models;

use Illuminate\Database\Eloquent\Model;

class MassActionConfig extends Model
{
    protected $fillable = [
        'model_class',
        'updatable_columns',
    ];

    protected $casts = [
        'updatable_columns' => 'array',
    ];
}
