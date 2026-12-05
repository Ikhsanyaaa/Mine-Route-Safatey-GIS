<?php

namespace App\Http\Controllers;

use App\Models\HaulRoute;
use App\Models\HazardPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MatanYadaev\EloquentSpatial\Enums\Srid;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;

class HaulRouteController extends Controller
{
    /**
     * Tampilkan seluruh jalur angkut (beserta titik bahayanya) dalam format GeoJSON FeatureCollection.
     */
    public function index(): JsonResponse
    {
        $routes = HaulRoute::withLength()
            ->with(['hazardPoints' => fn ($query) => $query->latest()])
            ->latest()
            ->get();

        $features = $routes
            ->map(fn (HaulRoute $route) => $route->toGeoJsonFeature(includeHazardPoints: true))
            ->values()
            ->all();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    /**
     * Simpan jalur angkut baru dari array koordinat [lng, lat].
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'path' => ['required', 'array', 'min:2'],
            'path.*' => ['required', 'array', 'size:2'],
            // Urutan input API adalah [longitude, latitude] sesuai standar GeoJSON
            'path.*.0' => ['required', 'numeric', 'between:-180,180'],
            'path.*.1' => ['required', 'numeric', 'between:-90,90'],
        ]);

        // Konstruktor Point pada laravel-eloquent-spatial menerima (latitude, longitude, srid)
        $points = collect($validated['path'])
            ->map(fn (array $coord) => new Point((float) $coord[1], (float) $coord[0], Srid::WGS84))
            ->all();

        $route = HaulRoute::create([
            'name' => $validated['name'],
            'path' => new LineString($points, Srid::WGS84),
        ]);

        $routeWithLength = HaulRoute::withLength()
            ->with('hazardPoints')
            ->findOrFail($route->id);

        return response()->json($routeWithLength->toGeoJsonFeature(includeHazardPoints: true), 201);
    }

    /**
     * Tampilkan satu jalur angkut beserta semua titik bahayanya sebagai GeoJSON FeatureCollection.
     */
    public function show(int $id): JsonResponse
    {
        $route = HaulRoute::withLength()
            ->with('hazardPoints')
            ->findOrFail($id);

        $features = collect([$route->toGeoJsonFeature()])
            ->merge($route->hazardPoints->map(fn (HazardPoint $point) => $point->toGeoJsonFeature()))
            ->values()
            ->all();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    /**
     * Hapus jalur angkut beserta seluruh titik bahayanya (cascade).
     */
    public function destroy(int $id): JsonResponse
    {
        $route = HaulRoute::findOrFail($id);
        $route->delete();

        return response()->json([
            'message' => 'Jalur angkut berhasil dihapus.',
        ]);
    }
}
