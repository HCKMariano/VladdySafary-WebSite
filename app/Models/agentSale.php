<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\{ Model, SoftDeletes };

class agentSale extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'agent_sales';
    protected $guarded = ['id'];
    protected $dates = ['delected_at'];

    public function images(){

        return $this->hasMany(agentSaleGallery::class, 'fk_idAgentSaleGallery');
    }
}
