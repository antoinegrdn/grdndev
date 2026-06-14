<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['profession_id', 'level', 'label', 'type', 'description'])]
class ProfessionUnlock extends Model
{
}
