<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Travel extends Model
{
    protected $table = 'travels';  // ← ДОБАВЬТЕ ЭТУ СТРОКУ

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'latitude',
        'longitude',
        'image_path',
        'cost',
        'cultural_places',
        'visit_places',
        'mobility_rating',
        'safety_rating',
        'population_rating',
        'vegetation_rating',
    ];

    protected $casts = [
        'cultural_places' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
