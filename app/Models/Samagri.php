<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Samagri extends Model
{
    use HasFactory;
    protected $table='pujasamagri';
    protected $fillable=[
        'name',
    ];
    
	public function scopeList($query)
    {
        return $query->orderBy('updated_at', 'desc');
    }
    

}
