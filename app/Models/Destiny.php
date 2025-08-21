<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class Destiny extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'destinies';
    protected $guarded = ['id'];
    protected $dates = ['delected_at'];
}
