<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SamagriPreference extends Model
{
    use HasFactory;
    protected $table='samagri_preferences';
    protected $fillable=[
        'samagri_id',
        'service_id',
    ];
}
