<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id', 'code', 'name', 'brand', 'type', 'protein_percent', 'stock_unit', 'img', 'description', 'is_active'])]
class Feed extends Model
{
    //
}
