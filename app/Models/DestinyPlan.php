<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class DestinyPlan extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'destiny_plans';
    protected $guarded = ['id'];
    protected $dates = ['delected_at'];    
}
