<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KarshenasiRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone_number',
        'date',
        'time',
        'neighborhood_id',
        'address',
        'brand_id',
        'brand_model_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class, 'neighborhood_id' , 'id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class , 'brand_id' , 'id');
    }

    public function brandModel()
    {
        return $this->belongsTo(BrandModel::class, 'brand_model_id' , 'id');
    }
}
