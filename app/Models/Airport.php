<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Airport extends Model
{
    protected $guarded = [];

    public function flights(): BelongsToMany
    {
        return $this->belongsToMany(Flight::class)->withPivot('id','status');
    }
}
