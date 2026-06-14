<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['profession_id', 'name', 'description', 'required_level'])]
class ProfessionSpecialization extends Model
{
}
