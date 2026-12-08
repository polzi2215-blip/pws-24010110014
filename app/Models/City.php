<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['province_id', 'code', 'name'])]
class City extends Model
{
    use SoftDeletes;

    // Relasi City ke Province
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    // Relasi City ke District
    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
