<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Upis extends Model
{
    protected $table = 'upis';
    protected $primaryKey = 'id';
    protected $fillable = ['id_polaznika', 'id_grupe', 'datum_polaska'];
    
    use HasFactory;

    // Veza sa Polaznik
    public function polaznik()
    {
        return $this->belongsTo(Polaznik::class, 'id_polaznika');
    }


    public function course()
    {
        return $this->belongsTo(Course::class, 'id_grupe');
    }
    
}

