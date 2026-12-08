<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['city_id', 'code', 'name'])]
class District extends Model
{
    use SoftDeletes;

    // Relasi District ke City
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
