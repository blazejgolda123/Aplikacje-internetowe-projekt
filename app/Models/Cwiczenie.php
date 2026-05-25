<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cwiczenie extends Model
{
    protected $table = 'cwiczenia';
    protected $fillable = ['nazwa', 'serie','powtórzenia','filmik', 'uwagi', 'przerwa', 'RIR','porady'];
    public function zestaw(): BelongsTo{
        return $this->belongsTo(Zestaw::class);
    }
    public function pytanie(): HasMany{
        return $this->hasMany(Pytania::class);
    }
    public function rozgrzewka(): HasMany{
        return $this->hasMany(Rozgrzewka::class);
    }
}
