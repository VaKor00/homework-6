<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products6 extends Model
{
    protected $table = 'products6';

    public $timestamps = false;

    protected $fillable = [        
        'name',
        'price',
        'url',
    ];
}
