<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pytania extends Model
{
    protected $table="pytania";
    protected $fillable = ['pytanie', 'odpowiedz'];
    public function zestaw(): BelongsTo{
        return $this->belongsTo(Zestaw::class);
    }
}
