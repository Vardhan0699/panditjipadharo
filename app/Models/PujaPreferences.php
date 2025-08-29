<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PujaPreferences extends Model{

    use HasFactory;

    protected $table='puja_preferences';
    protected $fillable=[
        'pandit_id',
        'service_id',
        'price',
        'status',
        
    ];
	
	public function providers(){
        return $this->belongsTo('App\Models\User','pandit_id','id')->withTrashed();
    }
}