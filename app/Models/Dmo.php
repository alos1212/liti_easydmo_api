<?php

namespace App\Models;

use Database\Factories\DmoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'entity_type',
    'continent_id',
    'country_id',
    'state_id',
    'city_id',
    'contact_email',
    'contact_phone',
    'website',
    'primary_color',
    'secondary_color',
    'title_color',
    'logo_path',
    'icon_path',
    'description',
])]
class Dmo extends Model
{
    /** @use HasFactory<DmoFactory> */
    use HasFactory;

    /**
     * Continent linked to the DMO.
     */
    public function continent(): BelongsTo
    {
        return $this->belongsTo(Continent::class, 'continent_id');
    }

    /**
     * Country linked to the DMO.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * State linked to the DMO.
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    /**
     * City linked to the DMO.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    /**
     * Users assigned to the DMO.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        return '/storage/'.ltrim($this->logo_path, '/');
    }

    public function getIconUrlAttribute(): ?string
    {
        if (! $this->icon_path) {
            return null;
        }

        return '/storage/'.ltrim($this->icon_path, '/');
    }

    /**
     * @return array<string, mixed>
     */
    public function toApiArray(): array
    {
        $this->loadMissing(['continent:id,name', 'country:id,name', 'state:id,name', 'city:id,name']);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'entity_type' => $this->entity_type,
            'continent_id' => $this->continent_id,
            'country_id' => $this->country_id,
            'state_id' => $this->state_id,
            'city_id' => $this->city_id,
            'continent' => $this->continent ? [
                'id' => $this->continent->id,
                'name' => $this->continent->name,
            ] : null,
            'country' => $this->country ? [
                'id' => $this->country->id,
                'name' => $this->country->name,
            ] : null,
            'state' => $this->state ? [
                'id' => $this->state->id,
                'name' => $this->state->name,
            ] : null,
            'city' => $this->city ? [
                'id' => $this->city->id,
                'name' => $this->city->name,
            ] : null,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'website' => $this->website,
            'primary_color' => $this->primary_color,
            'secondary_color' => $this->secondary_color,
            'title_color' => $this->resolveTitleColor(),
            'logo_url' => $this->logo_url,
            'icon_url' => $this->icon_url,
            'description' => $this->description,
        ];
    }

    private function resolveTitleColor(): string
    {
        $titleColor = is_string($this->getAttribute('title_color')) ? strtoupper($this->getAttribute('title_color')) : null;

        if ($titleColor && preg_match('/^#[0-9A-Fa-f]{6}$/', $titleColor) === 1) {
            return $titleColor;
        }

        $primaryColor = is_string($this->primary_color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $this->primary_color) === 1
            ? strtoupper($this->primary_color)
            : '#0A2E68';

        $rgb = sscanf($primaryColor, '#%02x%02x%02x');
        $luminance = ((0.299 * $rgb[0]) + (0.587 * $rgb[1]) + (0.114 * $rgb[2])) / 255;

        return $luminance > 0.62 ? '#0A2540' : '#FFFFFF';
    }
}
