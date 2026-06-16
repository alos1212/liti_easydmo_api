<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $table = 'country';

    public $timestamps = false;

    /**
     * Continent that owns the country.
     */
    public function continent(): BelongsTo
    {
        return $this->belongsTo(Continent::class, 'continent');
    }

    /**
     * States that belong to the country.
     */
    public function states(): HasMany
    {
        return $this->hasMany(State::class, 'country');
    }
}
