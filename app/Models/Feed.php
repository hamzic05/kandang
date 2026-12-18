<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'name',
    'brand',
    'feed_type',
    'protein_percent',
    'description',
    'image',
    'is_active',
])]
class Feed extends Model
{
    //
}