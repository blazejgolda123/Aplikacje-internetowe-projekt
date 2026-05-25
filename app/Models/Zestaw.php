<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Zestaw extends Model
{
    protected $table="zestawy";
    protected $fillable = ['nazwa', 'czas','cel','preferencja','equ','poziom','zdjecie'];
    public function cwiczenia(): HasMany{
        return $this->hasMany(Cwiczenie::class);
    }
    public function pytania(): HasMany{
        return $this->hasMany(Pytania::class);
    }
}
