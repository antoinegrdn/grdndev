<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['city_id', 'x', 'y', 'claim_type'])]
class Territory extends Model
{
}
