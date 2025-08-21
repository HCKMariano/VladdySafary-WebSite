<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class Subscribe extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'subscribes';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
}
