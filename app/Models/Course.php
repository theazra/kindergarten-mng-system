<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';
    protected $primaryKey = 'id';
    protected $fillable = ['naziv_grupe','uzrast','voditelj_grupe'];
    use HasFactory;


    public function zaposlenik()
    {
        return $this->belongsTo(Zaposlenik::class, 'voditelj_grupe');
    }

    public function polaznici()
    {
        return $this->hasMany(Polaznik::class, 'id_grupe');
    }

    public function upisi()
    {
        return $this->hasMany(Upis::class);  // Grupa ima više polaznika
    }

} 
