<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Uplata extends Model
{
    protected $table = 'uplate';
    protected $primaryKey = 'id';
    protected $fillable = ['id_polaznika', 'broj_racuna', 'iznos', 'datum_uplate'];
    
    use HasFactory;

    public function course() {
        return $this->belongsTo(Course::class, 'id_grupe');
    }

    public function upis()
    {
        return $this->belongsTo(Upis::class, 'id_upisa');
    }
    public function polaznik()
    {
        return $this->belongsTo(Polaznik::class, 'id_polaznika');
    }
    
    
}
