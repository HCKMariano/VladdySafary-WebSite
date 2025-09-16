<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{ Model, SoftDeletes };

class agentSaleGallery extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'agent_sale_galleries';
    protected $guarded = ['id'];
    protected $dates = ['delected_at'];
}
