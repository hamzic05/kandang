<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'name', 'type', 'brand', 'form', 'stock_unit', 'image', 'description', 'is_active'])]
class Medicine extends Model
{
    //
}
