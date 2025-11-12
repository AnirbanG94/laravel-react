<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    // protected $fillable = ['name', 'country_id'];

    public function country()
    {
        return $this->belongsTo(CountryMaster::class);
    }

    public function cities()
    {
        return $this->hasMany(City::class);
    }
}
