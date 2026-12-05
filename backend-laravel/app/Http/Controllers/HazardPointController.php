<?php

namespace App\Http\Controllers;

use App\Models\HazardPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MatanYadaev\EloquentSpatial\Enums\Srid;
use MatanYadaev\EloquentSpatial\Objects\Point;

class HazardPointController extends Controller
{
    /**
     * Simpan titik bahaya baru pada jalur angkut tertentu.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'haul_route_id' => ['required', 'integer', 'exists:haul_routes,id'],
            'type' => ['required', 'string', 'in:blind_curve,slope,flooding,cliff'],
            'description' => ['required', 'string'],
            'location' => ['required', 'array', 'size:2'],
            // Input koordinat [longitude, latitude]
            'location.0' => ['required', 'numeric', 'between:-180,180'],
            'location.1' => ['required', 'numeric', 'between:-90,90'],
            'status' => ['sometimes', 'string', 'in:pending,in_progress,resolved'],
            'photo_url' => ['nullable', 'string', 'max:2048'],
        ]);

        // Point menerima (latitude, longitude, srid)
        $point = new Point(
            (float) $validated['location'][1],
            (float) $validated['location'][0],
            Srid::WGS84
        );

        $hazardPoint = HazardPoint::create([
            'haul_route_id' => $validated['haul_route_id'],
            'type' => $validated['type'],
            'description' => $validated['description'],
            'location' => $point,
            'status' => $validated['status'] ?? 'pending',
            'photo_url' => $validated['photo_url'] ?? null,
        ]);

        return response()->json($hazardPoint->toGeoJsonFeature(), 201);
    }

    /**
     * Perbarui status penanganan titik bahaya (pending, in_progress, resolved).
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,in_progress,resolved'],
        ]);

        $hazardPoint = HazardPoint::findOrFail($id);
        $hazardPoint->update([
            'status' => $validated['status'],
        ]);

        return response()->json($hazardPoint->toGeoJsonFeature(), 200);
    }

    /**
     * Hapus titik bahaya berdasarkan ID.
     */
    public function destroy(int $id): JsonResponse
    {
        $hazardPoint = HazardPoint::findOrFail($id);
        $hazardPoint->delete();

        return response()->json([
            'message' => 'Titik bahaya berhasil dihapus.',
        ]);
    }
}
