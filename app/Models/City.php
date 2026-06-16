<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    protected $table = 'city';

    public $timestamps = false;

    /**
     * State that owns the city.
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state');
    }
}
