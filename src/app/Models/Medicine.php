<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id', 'code', 'name', 'type', 'brand', 'form', 'stock_unit', 'img', 'description', 'is_active'])]
class Medicine extends Model
{
    //
}
