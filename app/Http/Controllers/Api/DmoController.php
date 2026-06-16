<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Dmo;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DmoController extends Controller
{
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'data' => Dmo::query()
                ->with(['continent:id,name', 'country:id,name', 'state:id,name', 'city:id,name'])
                ->orderBy('name')
                ->get()
                ->map(fn (Dmo $dmo): array => $dmo->toApiArray())
                ->all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $dmo = Dmo::query()->create($this->prepareAttributes($validated, $request));

        return new JsonResponse([
            'message' => 'DMO created successfully.',
            'data' => $dmo->fresh()->toApiArray(),
        ], 201);
    }

    public function show(Dmo $dmo): JsonResponse
    {
        return new JsonResponse([
            'data' => $dmo->fresh()->toApiArray(),
        ]);
    }

    public function update(Request $request, Dmo $dmo): JsonResponse
    {
        $validated = $this->validatePayload($request, $dmo);
        $attributes = $this->prepareAttributes($validated, $request, $dmo);

        if (($validated['remove_logo'] ?? false) && ! $request->hasFile('logo') && $dmo->logo_path) {
            Storage::disk('public')->delete($dmo->logo_path);
            $attributes['logo_path'] = null;
        }

        if (($validated['remove_icon'] ?? false) && ! $request->hasFile('icon') && $dmo->icon_path) {
            Storage::disk('public')->delete($dmo->icon_path);
            $attributes['icon_path'] = null;
        }

        $dmo->fill($attributes)->save();

        return new JsonResponse([
            'message' => 'DMO updated successfully.',
            'data' => $dmo->fresh()->toApiArray(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?Dmo $dmo = null): array
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('dmos', 'name')->ignore($dmo),
            ],
            'entity_type' => ['required', 'string', 'max:120'],
            'continent_id' => ['nullable', 'integer', 'exists:continent,id'],
            'country_id' => ['nullable', 'integer', 'exists:country,id'],
            'state_id' => ['nullable', 'integer', 'exists:state,id'],
            'city_id' => ['nullable', 'integer', 'exists:city,id'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'title_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'icon' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_icon' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            $continentId = $request->integer('continent_id') ?: null;
            $countryId = $request->integer('country_id') ?: null;
            $stateId = $request->integer('state_id') ?: null;
            $cityId = $request->integer('city_id') ?: null;

            if ($countryId && ! $continentId) {
                $validator->errors()->add('continent_id', 'Select a continent for the selected country.');
            }

            if ($stateId && ! $countryId) {
                $validator->errors()->add('country_id', 'Select a country for the selected state.');
            }

            if ($cityId && ! $stateId) {
                $validator->errors()->add('state_id', 'Select a state for the selected city.');
            }

            if ($countryId && $continentId) {
                $country = Country::query()->find($countryId);

                if ($country && (int) $country->continent !== $continentId) {
                    $validator->errors()->add('country_id', 'The selected country does not belong to the selected continent.');
                }
            }

            if ($stateId && $countryId) {
                $state = State::query()->find($stateId);

                if ($state && (int) $state->country !== $countryId) {
                    $validator->errors()->add('state_id', 'The selected state does not belong to the selected country.');
                }
            }

            if ($cityId && $stateId) {
                $city = City::query()->find($cityId);

                if ($city && (int) $city->state !== $stateId) {
                    $validator->errors()->add('city_id', 'The selected city does not belong to the selected state.');
                }
            }
        });

        return $validator->validate();
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareAttributes(array $validated, Request $request, ?Dmo $dmo = null): array
    {
        $attributes = [
            'name' => trim((string) $validated['name']),
            'entity_type' => trim((string) $validated['entity_type']),
            'continent_id' => $validated['continent_id'] ?? null,
            'country_id' => $validated['country_id'] ?? null,
            'state_id' => $validated['state_id'] ?? null,
            'city_id' => $validated['city_id'] ?? null,
            'contact_email' => $this->nullableString($validated['contact_email'] ?? null),
            'contact_phone' => $this->nullableString($validated['contact_phone'] ?? null),
            'website' => $this->nullableString($validated['website'] ?? null),
            'primary_color' => strtoupper((string) $validated['primary_color']),
            'secondary_color' => strtoupper((string) $validated['secondary_color']),
            'description' => $this->nullableString($validated['description'] ?? null),
        ];

        if (array_key_exists('title_color', $validated)) {
            $attributes['title_color'] = strtoupper((string) $validated['title_color']);
        }

        if ($request->hasFile('logo')) {
            if ($dmo?->logo_path) {
                Storage::disk('public')->delete($dmo->logo_path);
            }

            $attributes['logo_path'] = $this->storeAsset($request->file('logo'));
        }

        if ($request->hasFile('icon')) {
            if ($dmo?->icon_path) {
                Storage::disk('public')->delete($dmo->icon_path);
            }

            $attributes['icon_path'] = $this->storeAsset($request->file('icon'));
        }

        return $attributes;
    }

    private function storeAsset(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('dmos', 'public');
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
