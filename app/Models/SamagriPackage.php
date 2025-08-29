<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class SamagriPackage extends Model
{
    use HasFactory;
    protected $table='samagripackage';
    protected $fillable=[
        'name',
	    'amount',
        'samagri_id',
    ];
    

    
}
