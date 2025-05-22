<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{

use HasFactory;

    protected $fillable = [
        'game',
        'account_name',
        'password',
        'price',
        'description',
        'region',
        'contact',
        'image',
    ];
    //
}

