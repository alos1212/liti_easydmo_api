<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationCatalogController extends Controller
{
    public function continents(): JsonResponse
    {
        return new JsonResponse([
            'data' => Continent::query()
                ->orderBy('name')
                ->get(['id', 'name'])
                ->all(),
        ]);
    }

    public function countries(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'continent_id' => ['nullable', 'integer', 'exists:continent,id'],
        ]);

        return new JsonResponse([
            'data' => Country::query()
                ->when(
                    isset($validated['continent_id']),
                    fn ($query) => $query->where('continent', $validated['continent_id']),
                )
                ->orderBy('name')
                ->get(['id', 'name', 'continent', 'iso_code', 'code'])
                ->all(),
        ]);
    }

    public function states(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'country_id' => ['nullable', 'integer', 'exists:country,id'],
        ]);

        return new JsonResponse([
            'data' => State::query()
                ->when(
                    isset($validated['country_id']),
                    fn ($query) => $query->where('country', $validated['country_id']),
                )
                ->orderBy('name')
                ->get(['id', 'name', 'country'])
                ->all(),
        ]);
    }

    public function cities(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'state_id' => ['nullable', 'integer', 'exists:state,id'],
        ]);

        return new JsonResponse([
            'data' => City::query()
                ->when(
                    isset($validated['state_id']),
                    fn ($query) => $query->where('state', $validated['state_id']),
                )
                ->orderBy('name')
                ->get(['id', 'name', 'state'])
                ->all(),
        ]);
    }
}
