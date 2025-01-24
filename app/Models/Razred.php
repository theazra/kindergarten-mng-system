<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Razred extends Model
{
    protected $table = 'razredi';
    protected $primaryKey = 'id';
    protected $fillable = ['naziv_razreda','uzrast','voditelj_grupe'];
    use HasFactory;

    public function zaposlenik()
    {
        return $this->belongsTo(Zaposlenik::class, 'voditelj_grupe');
    }

    
    public function polaznici()
    {
        return $this->hasMany(Polaznik::class, 'id_razred'); // Povezivanje preko 'id_razred' stranog ključa
    }
 


}
 