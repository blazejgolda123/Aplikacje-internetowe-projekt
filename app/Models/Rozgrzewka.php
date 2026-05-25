<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rozgrzewka extends Model
{
    protected $table="rozgrzewka";
    protected $fillable = ['nazwa', 'partia','serie','powtórzenia','filmik','uwagi'];
    public function cwiczenia(): BelongsTo{
        return $this->belongsTo(Cwiczenie::class);
    }
}
