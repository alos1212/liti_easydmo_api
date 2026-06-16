<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Continent extends Model
{
    protected $table = 'continent';

    public $timestamps = false;

    /**
     * Countries that belong to the continent.
     */
    public function countries(): HasMany
    {
        return $this->hasMany(Country::class, 'continent');
    }
}
