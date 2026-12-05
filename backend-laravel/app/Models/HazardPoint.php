<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

/**
 * Model untuk titik bahaya pada jalur angkut tambang.
 *
 * @property int $id
 * @property int $haul_route_id
 * @property string $type
 * @property string $description
 * @property Point $location
 * @property string $status
 * @property string|null $photo_url
 */
class HazardPoint extends Model
{
    use HasSpatial;

    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'haul_route_id',
        'type',
        'description',
        'location',
        'status',
        'photo_url',
    ];

    /**
     * Konversi tipe atribut, termasuk kolom spasial Point.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'location' => Point::class,
        ];
    }

    /**
     * Relasi setiap titik bahaya dimiliki oleh satu jalur angkut.
     */
    public function haulRoute(): BelongsTo
    {
        return $this->belongsTo(HaulRoute::class);
    }

    /**
     * Ubah instance titik bahaya menjadi format GeoJSON Feature.
     *
     * @return array<string, mixed>
     */
    public function toGeoJsonFeature(): array
    {
        return [
            'type' => 'Feature',
            'geometry' => $this->location?->toArray(),
            'properties' => [
                'id' => $this->id,
                'feature_type' => 'hazard_point',
                'haul_route_id' => $this->haul_route_id,
                'type' => $this->type,
                'description' => $this->description,
                'status' => $this->status,
                'photo_url' => $this->photo_url,
                'created_at' => $this->created_at?->toIso8601String(),
                'updated_at' => $this->updated_at?->toIso8601String(),
            ],
        ];
    }
}
