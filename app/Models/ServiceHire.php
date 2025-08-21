<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class ServiceHire extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'service_hires';
    protected $guarded = ['id'];
    protected $dates = ['delected_at'];
}
