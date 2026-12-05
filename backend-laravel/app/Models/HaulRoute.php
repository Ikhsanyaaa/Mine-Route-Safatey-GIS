<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

/**
 * Model untuk jalur angkut tambang (haul route).
 *
 * @property int $id
 * @property string $name
 * @property LineString $path
 */
class HaulRoute extends Model
{
    use HasSpatial;

    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'path',
    ];

    /**
     * Konversi tipe atribut, termasuk kolom spasial LineString.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'path' => LineString::class,
        ];
    }

    /**
     * Relasi satu jalur angkut memiliki banyak titik bahaya.
     */
    public function hazardPoints(): HasMany
    {
        return $this->hasMany(HazardPoint::class);
    }

    /**
     * Hitung panjang jalur angkut (meter) langsung menggunakan fungsi spasial PostGIS.
     */
    public function scopeWithLength(Builder $query): void
    {
        if (! $query->getQuery()->columns) {
            $query->select('*');
        }

        $query->selectRaw('COALESCE(ST_Length(path::geography), 0) AS length_meters');
    }

    /**
     * Ubah instance jalur angkut menjadi format GeoJSON Feature.
     *
     * @return array<string, mixed>
     */
    public function toGeoJsonFeature(bool $includeHazardPoints = false): array
    {
        $properties = [
            'id' => $this->id,
            'feature_type' => 'haul_route',
            'name' => $this->name,
            'length_meters' => isset($this->length_meters) ? round((float) $this->length_meters, 2) : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];

        if ($includeHazardPoints) {
            $properties['hazard_points'] = $this->hazardPoints
                ->map(fn (HazardPoint $point) => $point->toGeoJsonFeature())
                ->values()
                ->all();
        }

        return [
            'type' => 'Feature',
            'geometry' => $this->path?->toArray(),
            'properties' => $properties,
        ];
    }
}
