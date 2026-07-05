<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'block_name',
        'description',
        'status',
        'temp_path',
        'healthy',
        'infested',
        'unhealthy',
        'total',
        'health_percentage',
        'result_image',
        'geojson',
        'tiles'
    ];

    protected $casts = [
        'healthy' => 'integer',
        'infested' => 'integer',
        'unhealthy' => 'integer',
        'total' => 'integer',
        'health_percentage' => 'float',
    ];

    public function getTilesAttribute($value)
    {
        if (is_null($value)) {
            return null;
        }
        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return $decoded[0] ?? null;
        }
        return $value;
    }

    public function setTilesAttribute($value)
    {
        if (is_null($value)) {
            $this->attributes['tiles'] = null;
        } elseif (is_array($value)) {
            $this->attributes['tiles'] = json_encode($value);
        } else {
            $this->attributes['tiles'] = json_encode([$value]);
        }
    }
}
