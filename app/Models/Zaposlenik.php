<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zaposlenik extends Model
{
    //
    protected $table =  'zaposlenici';
    protected $primaryKey = 'id';
    protected $fillable = ['ime', 'prezime', 'godiste', 'adresa'];

    use HasFactory;
}
