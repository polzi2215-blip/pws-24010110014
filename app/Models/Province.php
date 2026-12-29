<?php

namespace App\Models;

use App\Observers\AuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[Fillable(['code', 'name'])]
#[ObservedBy([AuditObserver::class])]
class Province extends Model
{
    use SoftDeletes;

    public function cities()
    {
        return $this->hasMany(City::class);
    }
}