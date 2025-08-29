<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoojaRequest extends Model
{
    use HasFactory;
    protected $table = 'poojarequest';
    protected $fillable = [
        'name',
        'status'
    ];
}
