<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Facility extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'image',
        'description',
    ];

    public function classes()
    {
        return $this->belongsToMany(FlightClass::class, 'flight_class_facility', 'facilities_id', 'flight_class_id');
    }
}
