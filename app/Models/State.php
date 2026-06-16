<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $table = 'state';

    public $timestamps = false;

    /**
     * Country that owns the state.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country');
    }

    /**
     * Cities that belong to the state.
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class, 'state');
    }
}
