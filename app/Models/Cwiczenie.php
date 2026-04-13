<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cwiczenie extends Model
{
    protected $table = 'cwiczenia';
    protected $fillable = ['nazwa', 'serie','powtórzenia','filmik'];
    public function zestaw(): BelongsTo{
        return $this->belongsTo(Zestaw::class);
    }
}
