<?php

namespace App\Models;

use App\Observers\AuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[Fillable(['city_id', 'code', 'name'])]
#[ObservedBy([AuditObserver::class])]
class District extends Model
{
    use SoftDeletes;

    // Relasi District ke City
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}