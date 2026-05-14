<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Figurinha extends Model
{
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('quantidade');
    }
}
