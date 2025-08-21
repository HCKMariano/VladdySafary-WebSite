<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class Message extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'messages';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
}
