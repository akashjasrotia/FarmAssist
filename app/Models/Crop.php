<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'crop_name', 'crop_type', 'season', 'soil_type', 'description', 'image',
        'min_n','max_n','min_p','max_p','min_k','max_k','min_ph','max_ph','min_rainfall','max_rainfall'
    ];
}
