<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Polaznik extends Model
{
    protected $table =  'polaznici';
    protected $primaryKey = 'id';
    protected $fillable = ['ime', 'prezime', 'godiste', 'adresa','id_razred'];

    use HasFactory;

    // Veza sa modelom Upis (polaznik može imati više upisa)
    public function upisi()
    { 
        return $this->hasMany(Upis::class, 'id_polaznika');
    }
    // Definiši relaciju sa Upis modelom
    
    // Veza sa razredom
    public function razred()
    {
        return $this->belongsTo(Razred::class, 'id_razred');
    }

    // Veza sa grupom preko upisa
    public function course()
    {
        return $this->hasOneThrough(Course::class, Upis::class, 'id_polaznika', 'id', 'id', 'id_grupe');
    }

    // Veza sa uplatama kroz upis
    public function uplate()
    {
        return $this->hasManyThrough(Uplata::class, Upis::class, 'id_polaznika', 'id_upisa', 'id', 'id');
    }
}



