<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutineStep extends Model
{
    protected $table = 'routine_steps';

    protected $fillable = ['routine', 'step_no', 'step', 'minutes'];

    protected $casts = [];
}
