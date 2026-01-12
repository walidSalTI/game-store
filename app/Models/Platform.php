<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\GameVersion;
class Platform extends Model
{

    protected $fillable = [
        'name',
        'notes'
    ];

    public function gameVersions()
    {
        return $this->hasMany(GameVersion::class);
    }
}
