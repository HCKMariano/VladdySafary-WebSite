<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{Model, SoftDeletes};

class PackageType extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'package_types';
    protected $guarded = ['id'];
    protected $dates = ['delected_at'];     
}
